<?php

namespace App\Models;

use App\Core\Database;

/** Hambúrgueres mais pedidos, exibidos na home */
class FeaturedItem
{
    public static function all(): array
    {
        return Database::pdo()->query('SELECT * FROM featured_items ORDER BY sort_order ASC, id ASC')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM featured_items WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO featured_items (name, description, price, image, image_alt, sort_order) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['name'], $data['description'] ?? null, $data['price'] ?? null,
            $data['image'] ?? null, $data['image_alt'] ?? null, $data['sort_order'] ?? 0,
        ]);
        return (int) Database::pdo()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::pdo()->prepare(
            'UPDATE featured_items SET name = ?, description = ?, price = ?, image = ?, image_alt = ?, sort_order = ? WHERE id = ?'
        );
        $stmt->execute([
            $data['name'], $data['description'] ?? null, $data['price'] ?? null,
            $data['image'] ?? null, $data['image_alt'] ?? null, $data['sort_order'] ?? 0, $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::pdo()->prepare('DELETE FROM featured_items WHERE id = ?');
        $stmt->execute([$id]);
    }
}
