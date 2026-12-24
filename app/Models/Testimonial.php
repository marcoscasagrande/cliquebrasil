<?php

namespace App\Models;

use App\Core\Database;

class Testimonial
{
    public static function all(): array
    {
        return Database::pdo()->query('SELECT * FROM testimonials ORDER BY sort_order ASC, id ASC')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM testimonials WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO testimonials (name, rating, comment, avatar, sort_order) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['name'], $data['rating'] ?? 5, $data['comment'],
            $data['avatar'] ?? null, $data['sort_order'] ?? 0,
        ]);
        return (int) Database::pdo()->lastInsertId();
    }

    public static function delete(int $id): void
    {
        $stmt = Database::pdo()->prepare('DELETE FROM testimonials WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::pdo()->prepare(
            'UPDATE testimonials SET name = ?, rating = ?, comment = ?, avatar = ?, sort_order = ? WHERE id = ?'
        );
        $stmt->execute([
            $data['name'], $data['rating'] ?? 5, $data['comment'],
            $data['avatar'] ?? null, $data['sort_order'] ?? 0, $id,
        ]);
    }
}
