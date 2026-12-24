<?php

namespace App\Models;

use App\Core\Database;

class AdminUser
{
    public static function findByUsername(string $username): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM admin_users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM admin_users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function updatePassword(int $id, string $newPassword): void
    {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = Database::pdo()->prepare('UPDATE admin_users SET password_hash = ? WHERE id = ?');
        $stmt->execute([$hash, $id]);
    }

    public static function usernameExists(string $username, int $ignoreId): bool
    {
        $stmt = Database::pdo()->prepare('SELECT id FROM admin_users WHERE username = ? AND id != ?');
        $stmt->execute([$username, $ignoreId]);
        return (bool) $stmt->fetch();
    }

    public static function updateUsername(int $id, string $newUsername): void
    {
        $stmt = Database::pdo()->prepare('UPDATE admin_users SET username = ? WHERE id = ?');
        $stmt->execute([$newUsername, $id]);
    }

    public static function updateName(int $id, string $newName): void
    {
        $stmt = Database::pdo()->prepare('UPDATE admin_users SET name = ? WHERE id = ?');
        $stmt->execute([$newName, $id]);
    }

    public static function updateEmail(int $id, string $email): void
    {
        $stmt = Database::pdo()->prepare('UPDATE admin_users SET email = ? WHERE id = ?');
        $stmt->execute([$email, $id]);
    }

    public static function updateAvatar(int $id, string $avatarPath): void
    {
        $stmt = Database::pdo()->prepare('UPDATE admin_users SET avatar_path = ? WHERE id = ?');
        $stmt->execute([$avatarPath, $id]);
    }

    public static function findByEmail(string $email): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM admin_users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function setResetToken(int $id, string $token, string $expiresAt): void
    {
        $stmt = Database::pdo()->prepare('UPDATE admin_users SET reset_token = ?, reset_token_expires_at = ? WHERE id = ?');
        $stmt->execute([$token, $expiresAt, $id]);
    }

    public static function findByValidResetToken(string $token): ?array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT * FROM admin_users WHERE reset_token = ? AND reset_token_expires_at >= NOW() LIMIT 1'
        );
        $stmt->execute([$token]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function clearResetToken(int $id): void
    {
        $stmt = Database::pdo()->prepare('UPDATE admin_users SET reset_token = NULL, reset_token_expires_at = NULL WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function registerFailedAttempt(int $id, int $currentAttempts): void
    {
        $attempts = $currentAttempts + 1;
        $lockUntil = null;

        if ($attempts >= 3) {
            $lockUntil = (new \DateTime())->modify('+10 minutes')->format('Y-m-d H:i:s');
        }

        $stmt = Database::pdo()->prepare('UPDATE admin_users SET failed_attempts = ?, locked_until = ? WHERE id = ?');
        $stmt->execute([$attempts, $lockUntil, $id]);
    }

    public static function resetFailedAttempts(int $id): void
    {
        $stmt = Database::pdo()->prepare('UPDATE admin_users SET failed_attempts = 0, locked_until = NULL WHERE id = ?');
        $stmt->execute([$id]);
    }

    /** Retorna minutos restantes de bloqueio, ou 0 se não estiver bloqueado */
    public static function lockedMinutesRemaining(array $user): int
    {
        if (empty($user['locked_until'])) {
            return 0;
        }
        $now = new \DateTime();
        $until = new \DateTime($user['locked_until']);
        if ($until <= $now) {
            return 0;
        }
        return (int) ceil(($until->getTimestamp() - $now->getTimestamp()) / 60);
    }

    public static function all(): array
    {
        return Database::pdo()->query('SELECT id, name, username, email, avatar_path, role, created_at FROM admin_users ORDER BY id ASC')->fetchAll();
    }

    public static function countAdmins(): int
    {
        return (int) Database::pdo()->query("SELECT COUNT(*) FROM admin_users WHERE role = 'admin'")->fetchColumn();
    }

    public static function create(array $data): int
    {
        $hash = password_hash($data['password'], PASSWORD_DEFAULT);
        $stmt = Database::pdo()->prepare(
            'INSERT INTO admin_users (name, username, password_hash, role) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$data['name'], $data['username'], $hash, $data['role']]);
        return (int) Database::pdo()->lastInsertId();
    }

    public static function updateRole(int $id, string $role): void
    {
        $stmt = Database::pdo()->prepare('UPDATE admin_users SET role = ? WHERE id = ?');
        $stmt->execute([$role, $id]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::pdo()->prepare('DELETE FROM admin_users WHERE id = ?');
        $stmt->execute([$id]);
    }
}
