<?php

namespace App\Models;

use App\Core\Database;

class Supplier
{
    public static function all(): array
    {
        return Database::pdo()->query('SELECT * FROM suppliers ORDER BY sort_order ASC, id ASC')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM suppliers WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO suppliers (name, logo, description, website_url, sort_order) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['name'], $data['logo'] ?? null, $data['description'] ?? null,
            $data['website_url'] ?? null, $data['sort_order'] ?? 0,
        ]);
        return (int) Database::pdo()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::pdo()->prepare(
            'UPDATE suppliers SET name = ?, logo = ?, description = ?, website_url = ?, sort_order = ? WHERE id = ?'
        );
        $stmt->execute([
            $data['name'], $data['logo'] ?? null, $data['description'] ?? null,
            $data['website_url'] ?? null, $data['sort_order'] ?? 0, $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::pdo()->prepare('DELETE FROM suppliers WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function count(): int
    {
        return (int) Database::pdo()->query('SELECT COUNT(*) FROM suppliers')->fetchColumn();
    }
}
