<?php

namespace App\Models;

use App\Core\Database;

class TeamMember
{
    public static function all(): array
    {
        return Database::pdo()->query('SELECT * FROM team_members ORDER BY sort_order ASC, id ASC')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM team_members WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO team_members (name, role, photo, bio, link_url, sort_order) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['name'], $data['role'] ?? null, $data['photo'] ?? null,
            $data['bio'] ?? null, $data['link_url'] ?? null, $data['sort_order'] ?? 0,
        ]);
        return (int) Database::pdo()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::pdo()->prepare(
            'UPDATE team_members SET name = ?, role = ?, photo = ?, bio = ?, link_url = ?, sort_order = ? WHERE id = ?'
        );
        $stmt->execute([
            $data['name'], $data['role'] ?? null, $data['photo'] ?? null,
            $data['bio'] ?? null, $data['link_url'] ?? null, $data['sort_order'] ?? 0, $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::pdo()->prepare('DELETE FROM team_members WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function count(): int
    {
        return (int) Database::pdo()->query('SELECT COUNT(*) FROM team_members')->fetchColumn();
    }
}
