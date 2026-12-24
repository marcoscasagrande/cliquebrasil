<?php

namespace App\Models;

use App\Core\Database;

/** Arquivos em PDF anexados a um post ou página */
class Attachment
{
    public static function forEntity(string $type, int $id): array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT * FROM attachments WHERE entity_type = ? AND entity_id = ? ORDER BY sort_order ASC, id ASC'
        );
        $stmt->execute([$type, $id]);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM attachments WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(string $type, int $entityId, string $path, ?string $label, int $size, int $sortOrder = 0): int
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO attachments (entity_type, entity_id, file_path, label, file_size, sort_order) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$type, $entityId, $path, $label, $size, $sortOrder]);
        return (int) Database::pdo()->lastInsertId();
    }

    public static function delete(int $id): void
    {
        $stmt = Database::pdo()->prepare('DELETE FROM attachments WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function countForEntity(string $type, int $id): int
    {
        $stmt = Database::pdo()->prepare('SELECT COUNT(*) FROM attachments WHERE entity_type = ? AND entity_id = ?');
        $stmt->execute([$type, $id]);
        return (int) $stmt->fetchColumn();
    }
}
