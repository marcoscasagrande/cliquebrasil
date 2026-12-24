<?php

namespace App\Models;

use App\Core\Database;

class ActionLog
{
    public static function record(?int $adminId, string $adminName, string $action): void
    {
        try {
            $stmt = Database::pdo()->prepare(
                'INSERT INTO action_logs (admin_id, admin_name, action) VALUES (?, ?, ?)'
            );
            $stmt->execute([$adminId, $adminName, $action]);
        } catch (\Throwable $e) {
            // nunca deixa o log quebrar a ação em si
        }
    }

    public static function paginate(int $page, int $perPage = 30): array
    {
        $offset = ($page - 1) * $perPage;
        $stmt = Database::pdo()->prepare('SELECT * FROM action_logs ORDER BY created_at DESC LIMIT ? OFFSET ?');
        $stmt->bindValue(1, $perPage, \PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function countAll(): int
    {
        return (int) Database::pdo()->query('SELECT COUNT(*) FROM action_logs')->fetchColumn();
    }
}
