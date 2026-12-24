<?php

namespace App\Core;

/**
 * Proteção simples contra robôs em formulários, sem precisar de
 * serviços externos (captcha):
 *
 * 1. Campo "honeypot" escondido via CSS — só um robô preenche.
 * 2. Tempo mínimo entre carregar a página e enviar o formulário —
 *    robôs costumam enviar quase instantaneamente.
 */
class SpamGuard
{
    private const MIN_SECONDS = 3;

    /** Retorna true se o envio PARECE ser de um robô */
    public static function isBot(array $post): bool
    {
        if (!empty($post['website'])) {
            return true;
        }

        $startedAt = (int) ($post['form_ts'] ?? 0);
        if ($startedAt <= 0) {
            return true;
        }

        if ((time() - $startedAt) < self::MIN_SECONDS) {
            return true;
        }

        return false;
    }

    /** HTML do campo honeypot + timestamp, para incluir dentro do <form> */
    public static function fields(): string
    {
        $ts = time();
        return '<div class="hp-field" aria-hidden="true">'
             . '<label for="website">Deixe este campo em branco</label>'
             . '<input type="text" id="website" name="website" tabindex="-1" autocomplete="off">'
             . '</div>'
             . '<input type="hidden" name="form_ts" value="' . $ts . '">';
    }
}
