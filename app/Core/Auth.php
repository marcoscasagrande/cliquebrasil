<?php

namespace App\Core;

use App\Models\AdminUser;

class Auth
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_name(SESSION_NAME);
            session_set_cookie_params([
                'lifetime' => 0,
                'path'     => '/',
                'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            session_start();
        }
    }

    /**
     * Retorna: true (sucesso), false (senha errada) ou a string 'locked' (conta bloqueada).
     */
    public static function attempt(string $username, string $password)
    {
        $user = AdminUser::findByUsername($username);

        if (!$user) {
            return false;
        }

        $lockedMinutes = AdminUser::lockedMinutesRemaining($user);
        if ($lockedMinutes > 0) {
            return 'locked:' . $lockedMinutes;
        }

        if (password_verify($password, $user['password_hash'])) {
            AdminUser::resetFailedAttempts($user['id']);
            self::start();
            session_regenerate_id(true); // evita fixação de sessão
            $_SESSION['admin_id']   = $user['id'];
            $_SESSION['admin_name'] = $user['name'];
            $_SESSION['admin_role'] = $user['role'] ?? 'admin';
            $_SESSION['admin_avatar'] = $user['avatar_path'] ?? null;
            return true;
        }

        // Se um bloqueio anterior já venceu, recomeça a contagem de tentativas
        $anteriores = !empty($user['locked_until']) ? 0 : (int) $user['failed_attempts'];
        AdminUser::registerFailedAttempt($user['id'], $anteriores);
        return false;
    }

    public static function check(): bool
    {
        self::start();
        return isset($_SESSION['admin_id']);
    }

    public static function user(): ?array
    {
        self::start();
        if (!self::check()) {
            return null;
        }
        return [
            'id'   => $_SESSION['admin_id'],
            'name' => $_SESSION['admin_name'],
            'role' => $_SESSION['admin_role'] ?? 'admin',
            'avatar' => $_SESSION['admin_avatar'] ?? null,
        ];
    }

    public static function isAdmin(): bool
    {
        $user = self::user();
        return $user && in_array($user['role'] ?? 'admin', ['admin', 'master'], true);
    }

    public static function isMaster(): bool
    {
        $user = self::user();
        return $user && ($user['role'] ?? '') === 'master';
    }

    public static function logout(): void
    {
        self::start();
        session_unset();
        session_destroy();
    }

    /** Chame no início de qualquer controller de admin protegido */
    public static function requireAuth(): void
    {
        self::start();
        if (!self::check()) {
            header('Location: ' . BASE_URL . '/admin/login');
            exit;
        }

        // Usuário excluído ou rebaixado perde o acesso na hora, não só no próximo login
        $user = AdminUser::find((int) $_SESSION['admin_id']);
        if (!$user) {
            self::logout();
            header('Location: ' . BASE_URL . '/admin/login');
            exit;
        }
        $_SESSION['admin_name']   = $user['name'];
        $_SESSION['admin_role']   = $user['role'] ?? 'admin';
        $_SESSION['admin_avatar'] = $user['avatar_path'] ?? null;
    }
}
