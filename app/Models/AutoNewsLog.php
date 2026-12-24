<?php

namespace App\Models;

use App\Core\Database;

class AutoNewsLog
{
    public static function record(string $status, int $postsInseridos, ?string $fonteInicial, ?string $fonteFinal, ?string $detalhes = null): void
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO auto_news_log (status, posts_inseridos, fonte_inicial, fonte_final, detalhes) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$status, $postsInseridos, $fonteInicial, $fonteFinal, $detalhes]);
    }

    public static function recent(int $limit = 20): array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM auto_news_log ORDER BY id DESC LIMIT ' . (int) $limit);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function lastRun(): ?array
    {
        $row = Database::pdo()->query('SELECT * FROM auto_news_log ORDER BY id DESC LIMIT 1')->fetch();
        return $row ?: null;
    }
}
