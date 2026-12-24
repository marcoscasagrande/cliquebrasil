<?php

namespace App\Core;

/**
 * Proteção CSRF (Cross-Site Request Forgery) para o painel admin.
 *
 * Sem isso, um site malicioso poderia, em teoria, induzir o navegador
 * de alguém já logado no admin a disparar uma ação sem querer (tipo
 * excluir uma página) só por essa pessoa ter visitado uma página ruim
 * em outra aba. O token abaixo garante que a ação só é aceita se
 * realmente veio de um formulário do próprio site.
 */
class Csrf
{
    public static function token(): string
    {
        Auth::start();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /** HTML pronto para colar dentro de qualquer <form method="POST"> do admin */
    public static function field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(self::token()) . '">';
    }

    public static function verify(): bool
    {
        Auth::start();
        $sent = $_POST['csrf_token'] ?? '';
        return !empty($_SESSION['csrf_token']) && is_string($sent) && hash_equals($_SESSION['csrf_token'], $sent);
    }
}
