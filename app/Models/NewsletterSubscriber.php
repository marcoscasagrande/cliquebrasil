<?php

namespace App\Models;

use App\Core\Database;

class NewsletterSubscriber
{
    public static function subscribe(string $email): bool
    {
        try {
            $stmt = Database::pdo()->prepare('INSERT INTO newsletter_subscribers (email) VALUES (?)');
            $stmt->execute([$email]);
            return true;
        } catch (\PDOException $e) {
            // e-mail já cadastrado (UNIQUE) — não é um erro para o usuário
            return true;
        }
    }

    public static function all(): array
    {
        return Database::pdo()->query('SELECT * FROM newsletter_subscribers ORDER BY created_at DESC')->fetchAll();
    }

    public static function count(): int
    {
        return (int) Database::pdo()->query('SELECT COUNT(*) FROM newsletter_subscribers')->fetchColumn();
    }

    public static function delete(int $id): void
    {
        $stmt = Database::pdo()->prepare('DELETE FROM newsletter_subscribers WHERE id = ?');
        $stmt->execute([$id]);
    }
}
