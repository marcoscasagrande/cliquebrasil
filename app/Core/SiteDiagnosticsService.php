<?php

namespace App\Core;

use App\Models\SiteDiagnosticsLog;
use PDO;

/**
 * Diagnóstico de saúde do site — baseado no script diagnotico_site.php
 * do usuário, adaptado pra gravar o resultado no banco (em vez de um
 * arquivo .txt) a cada execução, e assim dar pra montar um gráfico de
 * tendência no admin em vez de só ver o "retrato" da última vez.
 */
class SiteDiagnosticsService
{
    public function run(): array
    {
        $alertas = [];
        $dados = [];

        // 1. Tempo de carregamento da home (requisição real)
        if (!function_exists('curl_init')) {
            $alertas[] = 'Extensão cURL do PHP não está habilitada — não deu pra medir o tempo de carregamento da home.';
        } else {
            $ch = curl_init(BASE_URL . '/');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['User-Agent: DiagnosticoSite/1.0']);
            $corpo = curl_exec($ch);
            $erroCurl = curl_error($ch);
            $dados['http_code'] = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $tempoTotal = curl_getinfo($ch, CURLINFO_TOTAL_TIME);
            $tempoTtfb = curl_getinfo($ch, CURLINFO_STARTTRANSFER_TIME);
            curl_close($ch);

            if ($erroCurl) {
                $alertas[] = 'Erro ao carregar a home: ' . $erroCurl;
            } else {
                $dados['ttfb_ms'] = (int) round($tempoTtfb * 1000);
                $dados['tempo_total_ms'] = (int) round($tempoTotal * 1000);
                $dados['tamanho_resposta_kb'] = round(strlen((string) $corpo) / 1024, 1);
                if ($tempoTtfb > 2) $alertas[] = 'Home lenta pra responder (TTFB acima de 2s).';
                if ($tempoTotal > 4) $alertas[] = 'Home demorando mais de 4s pra carregar tudo.';
            }
        }

        // 2. Conexão com o banco (reaproveita a conexão que o site já usa)
        $t0 = microtime(true);
        try {
            $pdo = Database::pdo();
            $dados['db_conexao_ms'] = round((microtime(true) - $t0) * 1000, 2);
        } catch (\Throwable $e) {
            $alertas[] = 'Erro de conexão com o banco: ' . $e->getMessage();
            $pdo = null;
        }

        if ($pdo instanceof PDO) {
            // 3. Tamanho da tabela de posts
            try {
                $dados['total_posts'] = (int) $pdo->query("SELECT COUNT(*) FROM posts")->fetchColumn();
                $tamanho = $pdo->query("
                    SELECT ROUND((data_length+index_length)/1024/1024, 2) AS total_mb
                    FROM information_schema.TABLES
                    WHERE table_schema = DATABASE() AND table_name = 'posts'
                ")->fetch();
                $dados['tamanho_tabela_mb'] = $tamanho['total_mb'] ?? null;
            } catch (\Throwable $e) {
                $alertas[] = 'Não consegui checar o tamanho da tabela de posts: ' . $e->getMessage();
            }

            // 4. Conexões ativas no MySQL agora
            try {
                $processos = $pdo->query('SHOW PROCESSLIST')->fetchAll();
                $dados['conexoes_ativas'] = count($processos);
                foreach ($processos as $p) {
                    $tempoP = (int) ($p['Time'] ?? 0);
                    if ($tempoP > 10) {
                        $alertas[] = "Conexão travada há {$tempoP}s (" . ($p['Command'] ?? '') . ')';
                    }
                }
            } catch (\Throwable $e) {
                // sem permissão pra SHOW PROCESSLIST em alguns hosts compartilhados — sem problema, ignora
            }
        }

        // 5. Carga do servidor e disco
        if (function_exists('sys_getloadavg')) {
            $load = sys_getloadavg();
            $dados['load_avg_1min'] = round($load[0] ?? 0, 2);
        }
        $espacoLivre = @disk_free_space(ROOT_PATH);
        $espacoTotal = @disk_total_space(ROOT_PATH);
        if ($espacoLivre && $espacoTotal) {
            $dados['disco_livre_percent'] = round(($espacoLivre / $espacoTotal) * 100, 1);
            if ($dados['disco_livre_percent'] < 10) {
                $alertas[] = 'Espaço em disco crítico: menos de 10% livre.';
            }
        }

        // 6. PHP
        $dados['php_version'] = phpversion();
        $dados['opcache_ativo'] = function_exists('opcache_get_status') && @opcache_get_status() ? 1 : 0;

        $dados['alertas'] = empty($alertas) ? null : implode(' | ', $alertas);

        SiteDiagnosticsLog::record($dados);

        return $dados;
    }
}
