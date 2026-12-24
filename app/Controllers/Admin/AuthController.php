<?php

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Models\ActionLog;
use App\Models\AdminUser;
use App\Core\Mailer;

/** Este controller NÃO estende AdminController (senão o login exigiria login) */
class AuthController
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            header('Location: ' . BASE_URL . '/admin');
            exit;
        }

        $error = null;
        require ROOT_PATH . '/app/Views/admin/login.php';
    }

    public function login(): void
    {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $result = Auth::attempt($username, $password);

        if ($result === true) {
            $user = Auth::user();
            ActionLog::record($user['id'] ?? null, $user['name'] ?? $username, 'entrou no painel');
            header('Location: ' . BASE_URL . '/admin');
            exit;
        }

        if (is_string($result) && strpos($result, 'locked:') === 0) {
            $minutes = (int) substr($result, 7);
            $error = "Muitas tentativas erradas. Tente novamente em {$minutes} minuto(s).";
        } else {
            $error = 'Usuário ou senha inválidos.';
        }

        require ROOT_PATH . '/app/Views/admin/login.php';
    }

    public function logout(): void
    {
        $user = Auth::user();
        if ($user) {
            ActionLog::record($user['id'], $user['name'], 'saiu do painel');
        }
        Auth::logout();
        header('Location: ' . BASE_URL . '/admin/login');
        exit;
    }

    public function showForgotPassword(): void
    {
        $sent = false;
        require ROOT_PATH . '/app/Views/admin/forgot-password.php';
    }

    public function sendResetLink(): void
    {
        $email = trim($_POST['email'] ?? '');

        // Sempre mostra a mesma mensagem de sucesso, exista ou não o e-mail —
        // evita que alguém descubra quais e-mails têm conta só tentando aqui.
        if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $user = AdminUser::findByEmail($email);
            if ($user) {
                $token = bin2hex(random_bytes(32));
                $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));
                AdminUser::setResetToken((int) $user['id'], $token, $expiresAt);

                $link = BASE_URL . '/admin/redefinir-senha?token=' . $token;
                $body = "Olá, {$user['name']}!\n\n"
                      . "Recebemos um pedido para redefinir sua senha do painel administrativo.\n\n"
                      . "Clique no link abaixo para escolher uma nova senha (válido por 1 hora):\n{$link}\n\n"
                      . "Se você não pediu isso, pode ignorar este e-mail — sua senha continua a mesma.";
                Mailer::send($email, 'Redefinir senha do painel', $body);
            }
        }

        $sent = true;
        require ROOT_PATH . '/app/Views/admin/forgot-password.php';
    }

    public function showResetPassword(): void
    {
        $token = $_GET['token'] ?? '';
        $user = $token ? AdminUser::findByValidResetToken($token) : null;
        $invalid = !$user;
        $error = null;
        require ROOT_PATH . '/app/Views/admin/reset-password.php';
    }

    public function resetPassword(): void
    {
        $token = $_POST['token'] ?? '';
        $user = $token ? AdminUser::findByValidResetToken($token) : null;

        if (!$user) {
            $invalid = true;
            $error = null;
            require ROOT_PATH . '/app/Views/admin/reset-password.php';
            return;
        }

        $newPassword = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if (strlen($newPassword) < 8 || $newPassword !== $confirm) {
            $invalid = false;
            $error = 'A senha deve ter ao menos 8 caracteres e a confirmação deve ser igual.';
            require ROOT_PATH . '/app/Views/admin/reset-password.php';
            return;
        }

        AdminUser::updatePassword((int) $user['id'], $newPassword);
        AdminUser::clearResetToken((int) $user['id']);
        ActionLog::record((int) $user['id'], $user['name'], 'redefiniu a senha via "esqueci minha senha"');

        header('Location: ' . BASE_URL . '/admin/login?senha_redefinida=1');
        exit;
    }
}
