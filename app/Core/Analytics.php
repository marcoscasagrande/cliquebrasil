<?php

namespace App\Core;

use App\Models\PageView;

/**
 * Registro simples de visitas, direto no banco de dados — sem depender
 * de nenhum serviço externo. Usa um cookie próprio (só um identificador
 * aleatório, sem nenhum dado pessoal) para diferenciar visitantes únicos
 * e alimentar o contador de "visitantes ao vivo" no admin.
 */
class Analytics
{
    private const COOKIE_NAME = 'bh_vid';

    /** Pedaços de user-agent que identificam robôs/crawlers, para não contar como visita */
    private const BOT_SIGNATURES = [
        'bot', 'crawl', 'spider', 'slurp', 'facebookexternalhit',
        'whatsapp', 'preview', 'monitor', 'pingdom', 'uptime',
    ];

    /** Caminhos típicos de varredura maliciosa/automática — não contam como visita real */
    private const SUSPICIOUS_PATH_SIGNATURES = [
        'wp-admin', 'wp-login', 'wp-content', 'wp-includes', 'xmlrpc.php',
        'alfacgiapi', 'alfa_data', '.alfa', 'phpmyadmin', '.env',
        '.git/', 'shell.php', 'wso.php', 'c99.php', 'llms.txt',
    ];

    public static function track(string $path): void
    {
        try {
            if (self::looksLikeBot() || self::looksLikeSuspiciousPath($path)) {
                return;
            }

            $visitorId = self::visitorId();
            PageView::record($path, $visitorId);
        } catch (\Throwable $e) {
            // Nunca deixa o rastreamento de visitas quebrar o carregamento da página
        }
    }

    private static function looksLikeSuspiciousPath(string $path): bool
    {
        $path = strtolower($path);
        foreach (self::SUSPICIOUS_PATH_SIGNATURES as $signature) {
            if (strpos($path, $signature) !== false) {
                return true;
            }
        }
        return false;
    }

    private static function looksLikeBot(): bool
    {
        $ua = strtolower($_SERVER['HTTP_USER_AGENT'] ?? '');
        if ($ua === '') {
            return true;
        }
        foreach (self::BOT_SIGNATURES as $signature) {
            if (strpos($ua, $signature) !== false) {
                return true;
            }
        }
        return false;
    }

    private static function visitorId(): string
    {
        if (!empty($_COOKIE[self::COOKIE_NAME]) && preg_match('/^[a-f0-9]{32}$/', $_COOKIE[self::COOKIE_NAME])) {
            return $_COOKIE[self::COOKIE_NAME];
        }

        $id = bin2hex(random_bytes(16));
        setcookie(self::COOKIE_NAME, $id, [
            'expires'  => time() + 60 * 60 * 24 * 365,
            'path'     => '/',
            'samesite' => 'Lax',
        ]);
        $_COOKIE[self::COOKIE_NAME] = $id;

        return $id;
    }
}
