<?php

namespace App\Models;

use App\Core\Database;

class SiteDiagnosticsLog
{
    public static function record(array $dados): void
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO site_diagnostics_log (
                http_code, ttfb_ms, tempo_total_ms, tamanho_resposta_kb, db_conexao_ms,
                total_posts, tamanho_tabela_mb, conexoes_ativas, load_avg_1min,
                disco_livre_percent, php_version, opcache_ativo, alertas
            ) VALUES (
                :http_code, :ttfb_ms, :tempo_total_ms, :tamanho_resposta_kb, :db_conexao_ms,
                :total_posts, :tamanho_tabela_mb, :conexoes_ativas, :load_avg_1min,
                :disco_livre_percent, :php_version, :opcache_ativo, :alertas
            )'
        );
        $stmt->execute([
            ':http_code'            => $dados['http_code'] ?? null,
            ':ttfb_ms'              => $dados['ttfb_ms'] ?? null,
            ':tempo_total_ms'       => $dados['tempo_total_ms'] ?? null,
            ':tamanho_resposta_kb'  => $dados['tamanho_resposta_kb'] ?? null,
            ':db_conexao_ms'        => $dados['db_conexao_ms'] ?? null,
            ':total_posts'          => $dados['total_posts'] ?? null,
            ':tamanho_tabela_mb'    => $dados['tamanho_tabela_mb'] ?? null,
            ':conexoes_ativas'      => $dados['conexoes_ativas'] ?? null,
            ':load_avg_1min'        => $dados['load_avg_1min'] ?? null,
            ':disco_livre_percent'  => $dados['disco_livre_percent'] ?? null,
            ':php_version'          => $dados['php_version'] ?? null,
            ':opcache_ativo'        => isset($dados['opcache_ativo']) ? (int) $dados['opcache_ativo'] : null,
            ':alertas'              => $dados['alertas'] ?? null,
        ]);

        // Mantém só os últimos 500 registros, pra não crescer pra sempre
        Database::pdo()->exec('DELETE FROM site_diagnostics_log WHERE id NOT IN (
            SELECT id FROM (SELECT id FROM site_diagnostics_log ORDER BY id DESC LIMIT 500) x
        )');
    }

    public static function recent(int $limit = 50): array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM site_diagnostics_log ORDER BY id DESC LIMIT ' . (int) $limit);
        $stmt->execute();
        return array_reverse($stmt->fetchAll()); // ordem cronológica, pro gráfico
    }

    public static function latest(): ?array
    {
        $row = Database::pdo()->query('SELECT * FROM site_diagnostics_log ORDER BY id DESC LIMIT 1')->fetch();
        return $row ?: null;
    }
}
