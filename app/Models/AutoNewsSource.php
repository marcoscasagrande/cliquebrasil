<?php

namespace App\Models;

use App\Core\Database;

class AutoNewsSource
{
    public static function all(): array
    {
        return Database::pdo()->query('SELECT * FROM auto_news_sources ORDER BY sort_order ASC, id ASC')->fetchAll();
    }

    public static function active(): array
    {
        return Database::pdo()->query("SELECT * FROM auto_news_sources WHERE is_active = 1 ORDER BY sort_order ASC, id ASC")->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM auto_news_sources WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO auto_news_sources (name, rss_url, category_name, is_active, sort_order) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            trim($data['name']),
            trim($data['rss_url']),
            !empty($data['category_name']) ? trim($data['category_name']) : null,
            $data['is_active'] ?? 1,
            $data['sort_order'] ?? 0,
        ]);
        return (int) Database::pdo()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::pdo()->prepare(
            'UPDATE auto_news_sources SET name = ?, rss_url = ?, category_name = ?, sort_order = ? WHERE id = ?'
        );
        $stmt->execute([
            trim($data['name']),
            trim($data['rss_url']),
            !empty($data['category_name']) ? trim($data['category_name']) : null,
            $data['sort_order'] ?? 0,
            $id,
        ]);
    }

    public static function toggleActive(int $id): void
    {
        $stmt = Database::pdo()->prepare('UPDATE auto_news_sources SET is_active = NOT is_active WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::pdo()->prepare('DELETE FROM auto_news_sources WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function count(): int
    {
        return (int) Database::pdo()->query('SELECT COUNT(*) FROM auto_news_sources')->fetchColumn();
    }
}
