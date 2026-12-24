<?php

namespace App\Models;

use App\Core\Database;

class ContactMessage
{
    public static function create(array $data): int
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO contact_messages (name, email, phone, message, source) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['name'], $data['email'], $data['phone'] ?? null, $data['message'],
            $data['source'] ?? 'contato',
        ]);
        return (int) Database::pdo()->lastInsertId();
    }

    public static function all(): array
    {
        return Database::pdo()->query('SELECT * FROM contact_messages ORDER BY created_at DESC')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM contact_messages WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function markRead(int $id): void
    {
        $stmt = Database::pdo()->prepare('UPDATE contact_messages SET is_read = 1 WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::pdo()->prepare('DELETE FROM contact_messages WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function countUnread(): int
    {
        return (int) Database::pdo()->query('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0')->fetchColumn();
    }

    public static function reply(int $id, string $replyText): void
    {
        $stmt = Database::pdo()->prepare(
            'UPDATE contact_messages SET reply_text = ?, replied_at = NOW(), is_read = 1 WHERE id = ?'
        );
        $stmt->execute([$replyText, $id]);
    }
}
