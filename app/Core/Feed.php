<?php

namespace App\Core;

/**
 * Leitura de RSS/Atom e busca da foto de cada matéria.
 */
class Feed
{
    private const USER_AGENT = 'Mozilla/5.0 (compatible; CliqueBrasilBot/1.0)';

    /** Baixa uma URL http(s), seguindo redirecionamentos. Retorna null se falhar. */
    public static function fetch(string $url, int $timeout = 12, ?int &$status = null): ?string
    {
        if (!preg_match('#^https?://#i', $url) || !function_exists('curl_init')) {
            return null;
        }
        $corpo = '';
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS      => 5,
            CURLOPT_PROTOCOLS      => CURLPROTO_HTTP | CURLPROTO_HTTPS,
            CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS,
            CURLOPT_TIMEOUT        => $timeout,
            CURLOPT_USERAGENT      => self::USER_AGENT,
            CURLOPT_ENCODING       => '',
            // Para de baixar aos 5 MB, pra não estourar a memória
            CURLOPT_WRITEFUNCTION  => function ($ch, $parte) use (&$corpo) {
                $corpo .= $parte;
                return strlen($corpo) > 5 * 1024 * 1024 ? 0 : strlen($parte);
            },
        ]);
        curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return ($corpo !== '' && $status < 400) ? $corpo : null;
    }

    /**
     * Converte o XML (RSS 2.0, RSS 1.0/RDF ou Atom) numa lista simples.
     * Retorna null se não for um feed.
     *
     * @return array<int,array{title:string,link:string,summary:string,content:string,categories:string[],images:string[]}>|null
     */
    public static function parse(string $xml): ?array
    {
        $anterior = libxml_use_internal_errors(true);
        $raiz = simplexml_load_string(ltrim($xml, "\xEF\xBB\xBF \t\r\n"), 'SimpleXMLElement', LIBXML_NOCDATA | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($anterior);
        if ($raiz === false) {
            return null;
        }

        $nos = $raiz->xpath('//*[local-name()="item" or local-name()="entry"]');
        if (!$nos) {
            return null;
        }

        $itens = [];
        foreach ($nos as $no) {
            $filhos = [];
            foreach ($no->xpath('./*') as $f) {
                $filhos[$f->getName()][] = $f;
            }
            $texto = fn(string $nome) => isset($filhos[$nome]) ? trim((string) $filhos[$nome][0]) : '';

            // Atom põe o endereço no atributo href
            $link = $texto('link');
            foreach ($filhos['link'] ?? [] as $l) {
                if ($link === '' && in_array((string) $l['rel'], ['', 'alternate'], true)) {
                    $link = trim((string) $l['href']);
                }
            }

            $summary = $texto('description') ?: $texto('summary');
            $content = $texto('encoded') ?: $texto('content');

            $categorias = [];
            foreach ($filhos['category'] ?? [] as $c) {
                $valor = trim((string) $c) ?: trim((string) $c['term']);
                if ($valor !== '') {
                    $categorias[] = $valor;
                }
            }

            $itens[] = [
                'title'      => html_entity_decode(strip_tags($texto('title')), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                'link'       => $link,
                'summary'    => $summary,
                'content'    => $content,
                'categories' => $categorias,
                'images'     => self::imagesFromItem($no, $summary . ' ' . $content, $link),
            ];
        }

        return $itens;
    }

    /** Todas as fotos candidatas que o próprio feed informa, da melhor pra pior */
    private static function imagesFromItem(\SimpleXMLElement $no, string $html, string $link): array
    {
        $comLargura = [];
        foreach ($no->xpath('.//*[local-name()="content" or local-name()="thumbnail" or local-name()="enclosure" or local-name()="imagem-destaque" or local-name()="link"]') ?: [] as $el) {
            $nome = $el->getName();
            $url = trim((string) ($el['url'] ?? ''));
            $tipo = strtolower((string) ($el['type'] ?? ''));

            if ($nome === 'imagem-destaque') {
                $url = trim((string) $el);
            } elseif ($nome === 'link') {
                $url = (string) $el['rel'] === 'enclosure' ? trim((string) $el['href']) : '';
            }
            // ignora vídeo e áudio
            if ($url === '' || ($tipo !== '' && strpos($tipo, 'image') !== 0) || preg_match('/\.(mp4|mp3|m4a|webm|mov)(\?|$)/i', $url)) {
                continue;
            }
            $comLargura[] = [$url, (int) ($el['width'] ?? 0)];
        }
        usort($comLargura, fn($a, $b) => $b[1] <=> $a[1]);

        $urls = array_merge(array_column($comLargura, 0), self::imagesFromHtml($html));

        return self::clean($urls, $link);
    }

    /** Fotos da própria página da matéria (og:image e afins) */
    public static function imagesFromPage(string $pageUrl): array
    {
        // Links do Google News são só redirecionamento: a imagem lá é o logo do Google
        if (preg_match('/(^|\.)news\.google\.com$/i', (string) parse_url($pageUrl, PHP_URL_HOST))) {
            return [];
        }
        $html = self::fetch($pageUrl, 10);
        if ($html === null) {
            return [];
        }

        $urls = [];
        preg_match_all('/<meta\b[^>]*>/i', $html, $metas);
        foreach ($metas[0] as $meta) {
            if (preg_match('/(?:property|name)\s*=\s*["\'](?:og:image(?::secure_url)?|twitter:image(?::src)?)["\']/i', $meta)
                && preg_match('/content\s*=\s*["\']([^"\']+)["\']/i', $meta, $m)) {
                $urls[] = $m[1];
            }
        }

        // Só procura fotos soltas dentro do texto da matéria, pra não pegar propaganda
        if (preg_match('#<article\b.*?</article>#is', $html, $artigo)) {
            $urls = array_merge($urls, self::imagesFromHtml($artigo[0]));
        }

        return self::clean($urls, $pageUrl);
    }

    private static function imagesFromHtml(string $html): array
    {
        preg_match_all('/<img\b[^>]*>/i', $html, $tags);
        $urls = [];
        foreach ($tags[0] as $tag) {
            // data-src primeiro: em sites com carregamento tardio o src é só um placeholder
            if (preg_match('/\sdata-(?:src|original|lazy-src)\s*=\s*["\']([^"\']+)["\']/i', $tag, $m)
                || preg_match('/\ssrc\s*=\s*["\']([^"\']+)["\']/i', $tag, $m)) {
                $urls[] = $m[1];
            }
        }
        return $urls;
    }

    /** Completa endereços relativos e tira logos, ícones, pixels e repetidas */
    private static function clean(array $urls, string $base): array
    {
        $partes = parse_url($base) ?: [];
        $origem = isset($partes['scheme'], $partes['host']) ? $partes['scheme'] . '://' . $partes['host'] : '';

        $limpas = [];
        foreach ($urls as $url) {
            $url = trim(html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if (strpos($url, '//') === 0) {
                $url = 'https:' . $url;
            } elseif (strpos($url, '/') === 0 && $origem !== '') {
                $url = $origem . $url;
            }
            if (!preg_match('#^https?://#i', $url)) {
                continue;
            }
            // Só o nome do arquivo: a palavra "selo" ou "banner" no caminho não descarta a foto
            $arquivo = basename((string) parse_url($url, PHP_URL_PATH));
            if (preg_match('/(logo|favicon|\bicon\b|avatar|placeholder|sprite|pixel|spacer|\.svg$)/i', $arquivo)) {
                continue;
            }
            $limpas[$url] = $url;
        }

        return array_values($limpas);
    }
}
