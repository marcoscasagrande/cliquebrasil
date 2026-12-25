<?php

namespace App\Core;

use App\Models\AutoNewsLog;
use App\Models\AutoNewsSource;
use App\Models\Category;
use App\Models\Setting;
use PDO;

/**
 * Robô de notícias automáticas: lê RSS de várias fontes (cadastradas
 * pelo admin em Notícias Automáticas → Fontes), reescreve com IA
 * (Gemini) e publica como post. Baseado no script original
 * auto_noticias.php do usuário, adaptado pra:
 *  - usar a MESMA conexão (App\Core\Database) que o resto do site usa,
 *    o que evita o post entrar com um horário "fora de sincronia" com
 *    o fuso horário da aplicação (bug real encontrado e corrigido);
 *  - ler a chave/modelo do Gemini e as opções de settings, em vez de
 *    ficar fixo no código;
 *  - ler as fontes RSS do banco (tabela auto_news_sources), cadastráveis
 *    pelo admin sem precisar editar código;
 *  - gravar um log de cada execução, visível no admin;
 *  - usar a imagem de fallback (fundo verde + logo) em vez de forçar
 *    rascunho quando não acha foto.
 */
class AutoNewsService
{
    private const MAX_CHAMADAS_POR_EXECUCAO = 6;
    private const ITENS_POR_FONTE = 2;

    private PDO $pdo;
    private array $settings;
    private bool $gemini_quota_excedida = false;
    private int $chamadas_ia_feitas = 0;
    private ?string $ultimoErroGemini = null;

    public function __construct(array $settings)
    {
        $this->pdo = Database::pdo();
        $this->settings = $settings;
    }

    /**
     * Roda uma execução do robô. Retorna um resumo (array) e já grava
     * o resultado em auto_news_log.
     */
    public function run(): array
    {
        if (empty($this->settings['auto_news_enabled'])) {
            $resumo = ['status' => 'desativado', 'novas_noticias' => 0, 'mensagem' => 'O robô está desligado em Configurações.'];
            AutoNewsLog::record('desativado', 0, null, null, $resumo['mensagem']);
            return $resumo;
        }

        $geminiKey = trim((string) ($this->settings['auto_news_gemini_key'] ?? ''));
        if ($geminiKey === '') {
            $resumo = ['status' => 'erro', 'novas_noticias' => 0, 'mensagem' => 'Nenhuma chave do Gemini configurada.'];
            AutoNewsLog::record('erro', 0, null, null, $resumo['mensagem']);
            $this->verificarEAlertar();
            return $resumo;
        }

        $fontes = AutoNewsSource::active();
        if (empty($fontes)) {
            $resumo = ['status' => 'erro', 'novas_noticias' => 0, 'mensagem' => 'Nenhuma fonte RSS cadastrada (ou todas desativadas).'];
            AutoNewsLog::record('erro', 0, null, null, $resumo['mensagem']);
            $this->verificarEAlertar();
            return $resumo;
        }

        // Impede duas execuções ao mesmo tempo (cron + botão), que duplicavam matérias
        $trava = @fopen(ROOT_PATH . '/storage/cache/auto_news.lock', 'c');
        if ($trava && !flock($trava, LOCK_EX | LOCK_NB)) {
            fclose($trava);
            return ['status' => 'ocupado', 'novas_noticias' => 0, 'mensagem' => 'Já existe uma execução em andamento.'];
        }
        // A execução passa fácil dos 30s padrão do PHP
        @set_time_limit(600);
        ignore_user_abort(true);

        $totalInseridos = 0;
        $totalFontes = count($fontes);

        // Acha de qual fonte continuar (rodízio) — por ID, não por posição,
        // já que a lista pode ter mudado (fonte nova, removida, etc.) desde
        // a última execução.
        $ultimoIdProcessado = (int) ($this->settings['auto_news_last_source_id'] ?? 0);
        $indiceInicial = 0;
        foreach ($fontes as $i => $f) {
            if ((int) $f['id'] === $ultimoIdProcessado) {
                $indiceInicial = ($i + 1) % $totalFontes;
                break;
            }
        }

        $ultimaFonteProcessada = $fontes[$indiceInicial];
        $detalhesLog = [];

        for ($i = 0; $i < $totalFontes; $i++) {
            $fonte = $fontes[($indiceInicial + $i) % $totalFontes];
            $ultimaFonteProcessada = $fonte;

            if ($this->gemini_quota_excedida || $this->chamadas_ia_feitas >= self::MAX_CHAMADAS_POR_EXECUCAO) {
                break;
            }

            $resultadoFonte = $this->processarFonte($fonte['name'], $fonte['rss_url'], $fonte['category_name'], $geminiKey);
            $totalInseridos += $resultadoFonte['inseridos'];
            if ($resultadoFonte['inseridos'] > 0) {
                $detalhesLog[] = "{$fonte['name']}: {$resultadoFonte['inseridos']} nova(s)";
            } else {
                $detalhesLog[] = "{$fonte['name']}: nada ({$resultadoFonte['motivo']})";
            }
        }

        $this->salvarUltimaFonte((int) $ultimaFonteProcessada['id']);

        $status = $this->gemini_quota_excedida ? 'parcial' : 'sucesso';
        $mensagem = $this->gemini_quota_excedida
            ? 'Cota do Gemini excedida nesta execução — continua na próxima.'
            : (empty($detalhesLog) ? 'Nenhuma matéria nova encontrada.' : implode('; ', $detalhesLog));

        AutoNewsLog::record($status, $totalInseridos, $fontes[$indiceInicial]['name'], $ultimaFonteProcessada['name'], $mensagem);
        $this->verificarEAlertar();

        if ($totalInseridos > 0) {
            \App\Controllers\HomeController::limparCache();
        }
        if ($trava) {
            flock($trava, LOCK_UN);
            fclose($trava);
        }

        return [
            'status'          => $status,
            'novas_noticias'  => $totalInseridos,
            'mensagem'        => $mensagem,
            'fonte_inicial'   => $fontes[$indiceInicial]['name'],
            'proxima_fonte'   => $ultimaFonteProcessada['name'],
        ];
    }

    private function salvarUltimaFonte(int $sourceId): void
    {
        $stmt = $this->pdo->prepare('UPDATE settings SET auto_news_last_source_id = ? WHERE id = 1');
        $stmt->execute([$sourceId]);
    }

    /**
     * Depois de cada execução, olha o histórico recente e decide se vale
     * mandar um e-mail avisando que o robô está com problema — assim você
     * fica sabendo no mesmo dia, em vez de descobrir só quando for olhar
     * o admin por outro motivo.
     *
     * Dispara quando:
     *  - a última execução deu erro de configuração (sem chave, sem fonte); ou
     *  - as últimas 5 execuções (contando essa) rodaram sem erro mas
     *    nenhuma publicou nada — sinal de que algo sistêmico está errado
     *    (modelo de IA indisponível, todas as fontes fora do ar, etc).
     *
     * Só manda de novo depois de 12h do último alerta, pra não spamar sua
     * caixa de entrada a cada 2h enquanto o problema não é resolvido.
     */
    private function verificarEAlertar(): void
    {
        $email = trim((string) ($this->settings['auto_news_alert_email'] ?? ''));
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        $ultimoAlerta = $this->settings['auto_news_last_alert_at'] ?? null;
        if ($ultimoAlerta && (time() - strtotime($ultimoAlerta)) < 12 * 3600) {
            return; // já alertou recentemente, evita spam
        }

        $recentes = AutoNewsLog::recent(5);
        if (empty($recentes)) {
            return;
        }

        $ultimo = $recentes[0];
        $motivo = null;

        if ($ultimo['status'] === 'erro') {
            $motivo = 'A última execução do robô falhou: ' . ($ultimo['detalhes'] ?? 'motivo não informado.');
        } elseif (count($recentes) >= 5 && !array_filter($recentes, fn($r) => (int) $r['posts_inseridos'] > 0)) {
            // as ultimas 5 (ou mais, se tiver) sem nenhuma matéria publicada
            $todasZero = true;
            foreach ($recentes as $r) {
                if ((int) $r['posts_inseridos'] > 0) { $todasZero = false; break; }
            }
            if ($todasZero) {
                $motivo = 'O robô rodou as últimas ' . count($recentes) . ' vezes sem publicar nenhuma matéria nova. '
                    . 'Isso costuma indicar um problema de configuração (modelo do Gemini indisponível, chave expirada, fontes fora do ar). '
                    . 'Última mensagem: ' . ($ultimo['detalhes'] ?? '');
            }
        }

        if ($motivo === null) {
            return;
        }

        $siteName = $this->settings['site_name'] ?? 'seu site';
        $assunto = "[{$siteName}] O robô de notícias automáticas está com problema";
        // O Mailer envia texto puro
        $corpo = "{$motivo}\n\nConfira em Admin → Notícias Automáticas.";

        Mailer::send($email, $assunto, $corpo);

        $stmt = $this->pdo->prepare('UPDATE settings SET auto_news_last_alert_at = NOW() WHERE id = 1');
        $stmt->execute();
    }

    private function processarFonte(string $nomeFonte, string $urlRss, ?string $categoriaFonte, string $geminiKey): array
    {
        $context = stream_context_create(['http' => ['header' => "User-Agent: Mozilla/5.0\r\n", 'timeout' => 10, 'ignore_errors' => true]]);
        $xmlConteudo = preg_match('#^https?://#i', $urlRss) ? @file_get_contents($urlRss, false, $context) : false;
        if (!$xmlConteudo) {
            return ['inseridos' => 0, 'motivo' => 'o link do RSS não respondeu'];
        }

        $rss = @simplexml_load_string($xmlConteudo);
        if (!$rss || !isset($rss->channel->item)) {
            return ['inseridos' => 0, 'motivo' => 'respondeu, mas não é um RSS válido (formato pode ter mudado)'];
        }

        $inseridos = 0;
        $contadorFonte = 0;
        $jaExistiam = 0;
        $iaFalhou = 0;
        $semTituloOuLink = 0;

        foreach ($rss->channel->item as $item) {
            if ($contadorFonte >= self::ITENS_POR_FONTE) break;
            if ($this->chamadas_ia_feitas >= self::MAX_CHAMADAS_POR_EXECUCAO) break;
            if ($this->gemini_quota_excedida) break;

            $tituloOriginal = trim((string) $item->title);
            // Mesmo corte usado ao gravar, senão links longos eram publicados de novo
            $linkMateria = mb_substr(trim((string) $item->link), 0, 500);
            if ($tituloOriginal === '' || !preg_match('#^https?://#i', $linkMateria)) {
                $semTituloOuLink++;
                continue;
            }

            // Já processamos essa matéria antes? (checa pelo link original, nunca pelo título)
            $stmtCheck = $this->pdo->prepare('SELECT id FROM posts WHERE original_url = ? LIMIT 1');
            $stmtCheck->execute([$linkMateria]);
            if ($stmtCheck->fetch()) {
                $jaExistiam++;
                continue;
            }

            $descricaoBruta = (string) $item->description;
            $descricaoOriginal = strip_tags($descricaoBruta);
            $imagemUrl = $this->extrairImagem($item, $descricaoBruta, $linkMateria);

            $categoriasRss = [];
            if (isset($item->category)) {
                foreach ($item->category as $cat) {
                    $valor = trim((string) $cat);
                    if ($valor !== '') $categoriasRss[] = $valor;
                }
            }

            $textoParaIa = $tituloOriginal . "\n\n" . $descricaoOriginal;
            $iaDados = $this->reescreverComIA($textoParaIa, $geminiKey);
            $this->chamadas_ia_feitas++;

            // Respeita o limite de requisições por minuto do free tier do Gemini
            sleep(5);

            if ($this->gemini_quota_excedida) {
                break;
            }

            if ($iaDados && !empty($iaDados['title'])
                && $this->inserirPost($iaDados, $tituloOriginal, $linkMateria, $imagemUrl, $categoriaFonte, $categoriasRss)) {
                $inseridos++;
                $contadorFonte++;
            } else {
                $iaFalhou++;
            }
        }

        if ($inseridos > 0) {
            return ['inseridos' => $inseridos, 'motivo' => null];
        }

        // Nada inserido — explica exatamente por quê, pra não ficar no escuro
        $motivos = [];
        if ($jaExistiam > 0) $motivos[] = "{$jaExistiam} já publicada(s) antes";
        if ($iaFalhou > 0) $motivos[] = "IA falhou em {$iaFalhou} tentativa(s)" . ($this->ultimoErroGemini ? ": {$this->ultimoErroGemini}" : '');
        if ($semTituloOuLink > 0) $motivos[] = "{$semTituloOuLink} sem título/link no RSS";
        if (empty($motivos)) $motivos[] = 'RSS sem matérias no momento';

        return ['inseridos' => 0, 'motivo' => implode(', ', $motivos)];
    }

    private function extrairImagem($item, string $descricaoBruta, string $linkMateria): ?string
    {
        $namespaces = $item->getNameSpaces(true);

        if (isset($item->{'imagem-destaque'})) {
            $candidata = trim((string) $item->{'imagem-destaque'});
            if ($candidata && !$this->pareceLogoOuIcone($candidata)) return $candidata;
        }

        if (isset($namespaces['media'])) {
            $media = $item->children($namespaces['media']);
            if (isset($media->content)) {
                $candidata = (string) $media->content->attributes()->url;
                if ($candidata && !$this->pareceLogoOuIcone($candidata)) return $candidata;
            }
        }

        if (isset($item->enclosure)) {
            $candidata = (string) $item->enclosure->attributes()->url;
            if ($candidata && !$this->pareceLogoOuIcone($candidata)) return $candidata;
        }

        if (isset($namespaces['content'])) {
            $contentNs = $item->children($namespaces['content']);
            if (isset($contentNs->encoded)) {
                $htmlCompleto = (string) $contentNs->encoded;
                if (preg_match_all('/<img[^>]+src=["\']([^"\']+)["\']/i', $htmlCompleto, $matches)) {
                    foreach ($matches[1] as $candidata) {
                        if ($this->pareceLogoOuIcone($candidata)) continue;
                        if (stripos($candidata, 'data:image') === 0) continue;
                        return $candidata;
                    }
                }
            }
        }

        if (preg_match_all('/<img[^>]+src=["\']([^"\']+)["\']/i', $descricaoBruta, $matches)) {
            foreach ($matches[1] as $candidata) {
                if ($this->pareceLogoOuIcone($candidata)) continue;
                return $candidata;
            }
        }

        return $this->buscarImagemNaPagina($linkMateria);
    }

    private function pareceLogoOuIcone(string $url): bool
    {
        if (preg_match('/(logo|icon|favicon|avatar|brasao|selo|banner|placeholder|sprite)/i', $url)) {
            return true;
        }
        // Domínios de assets/branding do próprio Google — nunca é foto de matéria
        $host = parse_url($url, PHP_URL_HOST);
        if ($host && preg_match('/(^|\.)(gstatic\.com|googleusercontent\.com\/a\/|ssl\.google-analytics\.com)$/i', $host)) {
            return true;
        }
        return false;
    }

    private function buscarImagemNaPagina(?string $urlPagina): ?string
    {
        if (!$urlPagina) return null;

        // Links do Google News (news.google.com/rss/articles/...) são só uma
        // página de redirecionamento, não a matéria de verdade — a imagem
        // que aparece lá é o logo/selo do Google, não uma foto da notícia.
        // Melhor nem tentar raspar essas: cai no fallback (fundo verde + logo)
        // em vez de arriscar pegar o logo errado.
        $host = parse_url($urlPagina, PHP_URL_HOST);
        if ($host && preg_match('/(^|\.)news\.google\.com$/i', $host)) {
            return null;
        }

        $context = stream_context_create(['http' => ['header' => "User-Agent: Mozilla/5.0\r\n", 'timeout' => 8]]);
        $html = @file_get_contents($urlPagina, false, $context);
        if (!$html) return null;

        if (preg_match('/<meta[^>]+property=["\']og:image["\'][^>]+content=["\']([^"\']+)["\']/i', $html, $m)
            || preg_match('/<meta[^>]+content=["\']([^"\']+)["\'][^>]+property=["\']og:image["\']/i', $html, $m)) {
            if (!empty($m[1]) && !$this->pareceLogoOuIcone($m[1])) {
                return $m[1];
            }
        }

        if (preg_match_all('/<img[^>]+src=["\']([^"\']+)["\']/i', $html, $matches)) {
            foreach ($matches[1] as $candidata) {
                if ($this->pareceLogoOuIcone($candidata)) continue;
                if (stripos($candidata, 'data:image') === 0) continue;
                if (preg_match('/\.svg(\?|$)/i', $candidata)) continue;
                return $candidata;
            }
        }

        return null;
    }

    private function reescreverComIA(string $textoOriginal, string $apiKey): ?array
    {
        $modelo = trim((string) ($this->settings['auto_news_gemini_model'] ?? 'gemini-3.1-flash-lite'));
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$modelo}:generateContent?key=" . $apiKey;

        $prompt = "Você é um jornalista profissional e especialista em SEO. \n"
            . "Reescreva a notícia a seguir criando uma matéria inédita, fluida e com tom jornalístico em Português do Brasil.\n"
            . "Retorne a resposta ESTRITAMENTE em formato JSON com a seguinte estrutura de chaves:\n"
            . "- \"title\": Título chamativo para a matéria (máximo 200 caracteres).\n"
            . "- \"excerpt\": Um resumo/linha de apoio instigante (máximo 280 caracteres).\n"
            . "- \"content\": Conteúdo completo formatado em HTML simples com parágrafos (<p>), sem usar a tag <html> ou <body>.\n"
            . "- \"image_alt\": Descrição textual curta para a imagem principal da notícia.\n"
            . "- \"meta_title\": Título otimizado para buscadores (SEO, até 60 caracteres).\n"
            . "- \"meta_description\": Descrição atraente para mecanismos de busca (SEO, até 150 caracteres).\n\n"
            . "Conteúdo Original:\n" . $textoOriginal;

        $data = [
            'contents' => [['parts' => [['text' => $prompt]]]],
            'generationConfig' => ['responseMimeType' => 'application/json'],
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 15);

        $response = curl_exec($ch);
        $err = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($err) {
            error_log('[AutoNews/Gemini] Erro de conexão: ' . $err);
            $this->ultimoErroGemini = 'erro de conexão (' . $err . ')';
            return null;
        }

        if ($httpCode === 429) {
            $this->gemini_quota_excedida = true;
            $this->ultimoErroGemini = 'cota da API excedida (HTTP 429)';
        }

        $resultado = json_decode($response, true);
        if (!isset($resultado['candidates'][0]['content']['parts'][0]['text'])) {
            error_log('[AutoNews/Gemini] HTTP ' . $httpCode . ' resposta inesperada: ' . substr((string) $response, 0, 1000));
            $motivoResumo = $resultado['error']['message'] ?? "HTTP {$httpCode}";
            $this->ultimoErroGemini = "resposta inesperada da API ({$motivoResumo})";
            return null;
        }

        $jsonTexto = $resultado['candidates'][0]['content']['parts'][0]['text'];
        // Às vezes o Gemini embrulha a resposta em markdown (```json ... ```)
        // mesmo com responseMimeType=application/json — limpa antes de decodificar.
        $jsonTexto = preg_replace('/^```(?:json)?\s*|\s*```$/i', '', trim($jsonTexto));
        $decodificado = json_decode($jsonTexto, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log('[AutoNews/Gemini] Falha ao decodificar JSON: ' . json_last_error_msg());
            $this->ultimoErroGemini = 'JSON inválido na resposta (' . json_last_error_msg() . ')';
            return null;
        }

        if (!is_array($decodificado)) {
            return null;
        }
        // Descarta campos que não vieram como texto
        return array_filter($decodificado, 'is_string');
    }

    /**
     * O texto vem de fontes externas passando pela IA: só deixa tags simples,
     * sem nenhum atributo (nada de script, onclick, iframe etc).
     */
    public static function limparHtml(string $html): string
    {
        $html = preg_replace('#<(script|style)\b[^>]*>.*?</\1\s*>#is', '', $html);
        $html = strip_tags($html, '<p><br><h2><h3><h4><ul><ol><li><strong><em><b><i><blockquote>');
        return (string) preg_replace('#<(/?)([a-z0-9]+)\b[^>]*>#i', '<$1$2>', $html);
    }

    private function gerarSlug(string $texto): string
    {
        if (function_exists('transliterator_transliterate')) {
            $texto = transliterator_transliterate('Any-Latin; Latin-ASCII; Lower()', $texto);
        } else {
            $texto = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $texto);
            $texto = strtolower((string) $texto);
        }
        $texto = preg_replace('/[^a-z0-9\s-]/', '', (string) $texto);
        $texto = preg_replace('/[\s-]+/', '-', (string) $texto);
        return trim((string) $texto, '-');
    }

    private function obterCategoriaId(array $candidatos, ?int $idPadrao): ?int
    {
        static $cache = [];
        foreach ($candidatos as $nome) {
            $nome = trim((string) $nome);
            if ($nome === '') continue;
            if (array_key_exists($nome, $cache)) {
                if ($cache[$nome] !== null) return $cache[$nome];
                continue;
            }
            $slugCandidato = $this->gerarSlug($nome);
            $stmt = $this->pdo->prepare('SELECT id FROM categories WHERE name = ? OR slug = ? LIMIT 1');
            $stmt->execute([$nome, $slugCandidato]);
            $resultado = $stmt->fetch();
            if ($resultado) {
                $cache[$nome] = (int) $resultado['id'];
                return $cache[$nome];
            }
            $cache[$nome] = null;
        }
        return $idPadrao;
    }

    private function inserirPost(array $iaDados, string $tituloOriginal, string $linkMateria, ?string $imagemUrl, ?string $categoriaFonte, array $categoriasRss): bool
    {
        $agora = date('Y-m-d H:i:s');

        $novoTitulo = mb_substr($iaDados['title'], 0, 220);
        $novoSlug = mb_substr($this->gerarSlug($novoTitulo), 0, 180);
        $excerpt = mb_substr($iaDados['excerpt'] ?? '', 0, 300);
        $conteudoHtml = self::limparHtml($iaDados['content'] ?? '');
        $imagemAlt = mb_substr($iaDados['image_alt'] ?? $novoTitulo, 0, 200);
        $metaTitle = mb_substr($iaDados['meta_title'] ?? $novoTitulo, 0, 200);
        $metaDesc = mb_substr($iaDados['meta_description'] ?? $excerpt, 0, 300);
        // Sem imagem encontrada: deixa em branco. O site mostra a imagem de
        // fallback (fundo verde + logo) automaticamente nesse caso — não
        // precisa mais forçar rascunho só por falta de foto.
        //
        // Quando tem imagem, baixa e guarda no próprio servidor em vez de
        // só linkar pra fonte externa — se o site original apagar ou
        // trocar a foto depois, a sua continua funcionando. Se o download
        // falhar por algum motivo (site fora do ar, timeout), cai no link
        // externo mesmo como plano B, em vez de perder a imagem de vez.
        $imagemUrlOk = null;
        if ($imagemUrl) {
            $imagemUrlOk = Uploader::downloadFromUrl($imagemUrl);
            if (!$imagemUrlOk) {
                $imagemUrlOk = mb_substr($imagemUrl, 0, 500);
            }
        }

        $defaultCategoryId = $this->settings['auto_news_default_category_id'] ?? null;
        $candidatosCategoria = array_merge(
            [$categoriaFonte],
            $categoriasRss,
            ['Notícias']
        );
        $categoriaId = $this->obterCategoriaId($candidatosCategoria, $defaultCategoryId ? (int) $defaultCategoryId : null);

        // Garante slug/título únicos
        $stmtCheck = $this->pdo->prepare('SELECT id FROM posts WHERE slug = ? OR title = ?');
        $stmtCheck->execute([$novoSlug, $novoTitulo]);
        if ($stmtCheck->fetch()) {
            $sufixo = substr(md5(uniqid('', true)), 0, 6);
            $novoSlug = mb_substr($novoSlug, 0, 173) . '-' . $sufixo;
        }

        $authorId = $this->settings['auto_news_default_author_id'] ?? null;

        $stmt = $this->pdo->prepare(
            'INSERT INTO posts (
                slug, title, excerpt, content, featured_image, image_alt,
                meta_title, meta_description, is_featured, category_id,
                author_id, status, published_at, original_title, original_url, created_at, updated_at
            ) VALUES (
                :slug, :title, :excerpt, :content, :featured_image, :image_alt,
                :meta_title, :meta_description, 0, :category_id,
                :author_id, :status, :published_at, :original_title, :original_url, :created_at, :updated_at
            )'
        );

        try {
            $stmt->execute([
                ':slug'             => $novoSlug,
                ':title'            => $novoTitulo,
                ':excerpt'          => $excerpt,
                ':content'          => $conteudoHtml,
                ':featured_image'   => $imagemUrlOk,
                ':image_alt'        => $imagemAlt,
                ':meta_title'       => $metaTitle,
                ':meta_description' => $metaDesc,
                ':category_id'      => $categoriaId,
                ':author_id'        => $authorId ? (int) $authorId : null,
                ':status'           => 'published',
                ':published_at'     => $agora,
                ':original_title'   => mb_substr($tituloOriginal, 0, 255),
                ':original_url'     => mb_substr($linkMateria, 0, 500),
                ':created_at'       => $agora,
                ':updated_at'       => $agora,
            ]);
            return true;
        } catch (\PDOException $e) {
            error_log('[AutoNews] Falha ao gravar post: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Testa UMA fonte RSS de verdade (sem publicar nada) — só confere se
     * o link responde, se o conteúdo é um RSS válido, e quantas matérias
     * tem nele agora. Usado pelo botão "Testar fontes" no admin.
     */
    public function testarFonte(string $urlRss): array
    {
        $context = stream_context_create(['http' => [
            'header' => "User-Agent: Mozilla/5.0\r\n",
            'timeout' => 10,
            'ignore_errors' => true,
        ]]);

        $t0 = microtime(true);
        $conteudo = preg_match('#^https?://#i', $urlRss) ? @file_get_contents($urlRss, false, $context) : false;
        $tempoMs = (int) round((microtime(true) - $t0) * 1000);

        $httpStatus = null;
        if (isset($http_response_header) && is_array($http_response_header)) {
            foreach ($http_response_header as $linhaCabecalho) {
                if (preg_match('#^HTTP/\S+\s+(\d{3})#', $linhaCabecalho, $m)) {
                    $httpStatus = (int) $m[1];
                }
            }
        }

        if ($conteudo === false) {
            return ['ok' => false, 'itens' => 0, 'tempo_ms' => $tempoMs, 'http_status' => $httpStatus, 'erro' => 'Não respondeu (tempo esgotado ou link inválido).'];
        }

        if ($httpStatus !== null && $httpStatus >= 400) {
            return ['ok' => false, 'itens' => 0, 'tempo_ms' => $tempoMs, 'http_status' => $httpStatus, 'erro' => "Respondeu com erro HTTP {$httpStatus}."];
        }

        $rss = @simplexml_load_string($conteudo);
        if (!$rss || !isset($rss->channel->item)) {
            return ['ok' => false, 'itens' => 0, 'tempo_ms' => $tempoMs, 'http_status' => $httpStatus, 'erro' => 'Respondeu, mas o conteúdo não é um RSS válido (o feed pode ter mudado de formato).'];
        }

        $totalItens = count($rss->channel->item);
        if ($totalItens === 0) {
            return ['ok' => false, 'itens' => 0, 'tempo_ms' => $tempoMs, 'http_status' => $httpStatus, 'erro' => 'RSS válido, mas sem nenhuma matéria no momento.'];
        }

        return ['ok' => true, 'itens' => $totalItens, 'tempo_ms' => $tempoMs, 'http_status' => $httpStatus, 'erro' => null];
    }

    /**
     * Testa todas as fontes cadastradas (ativas ou não) e devolve o
     * resultado de cada uma, indexado pelo ID da fonte.
     *
     * @param AutoNewsSource[]|array $fontes lista de fontes (linhas do banco)
     */
    public function testarFontes(array $fontes): array
    {
        $resultados = [];
        foreach ($fontes as $fonte) {
            $resultados[$fonte['id']] = $this->testarFonte($fonte['rss_url']);
        }
        return $resultados;
    }
}
