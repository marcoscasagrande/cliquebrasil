<?php

namespace App\Core;

use App\Models\Setting;

/**
 * Envio de e-mail.
 *
 * Se houver dados de SMTP preenchidos em Configurações > E-mail, o envio
 * é feito por lá — autenticado, com muito mais chance de chegar de verdade
 * (em vez de cair em spam ou ser bloqueado, como costuma acontecer com a
 * função mail() nativa do PHP em hospedagem compartilhada).
 *
 * Se os campos de SMTP estiverem vazios, cai de volta para mail() do PHP.
 */
class Mailer
{
    public static function send(string $to, string $subject, string $body, string $replyTo = ''): bool
    {
        // Quebra de linha em endereço permitiria injetar cabeçalhos
        $to = str_replace(["\r", "\n"], '', $to);
        $replyTo = str_replace(["\r", "\n"], '', $replyTo);

        $settings = Setting::get();
        $fromName = ($settings['site_name'] ?? "Site") . '';

        if (!empty($settings['smtp_host']) && !empty($settings['smtp_user'])) {
            $ok = self::sendViaSmtp($settings, $to, $subject, $body, $replyTo, $fromName);
            if ($ok) {
                return true;
            }
            // se o SMTP falhar por algum motivo, tenta o mail() nativo como último recurso
        }

        return self::sendViaPhpMail($to, $subject, $body, $replyTo, $fromName);
    }

    private static function sendViaPhpMail(string $to, string $subject, string $body, string $replyTo, string $fromName): bool
    {
        $headers   = [];
        $headers[] = 'MIME-Version: 1.0';
        $headers[] = 'Content-Type: text/plain; charset=UTF-8';
        $headers[] = 'From: ' . self::encodeHeader($fromName) . ' <nao-responda@' . self::domainFromUrl() . '>';

        if ($replyTo !== '') {
            $headers[] = 'Reply-To: ' . $replyTo;
        }

        return @mail($to, self::encodeHeader($subject), $body, implode("\r\n", $headers));
    }

    private static function sendViaSmtp(array $settings, string $to, string $subject, string $body, string $replyTo, string $fromName): bool
    {
        $host   = $settings['smtp_host'];
        $port   = (int) ($settings['smtp_port'] ?? 587);
        $user   = $settings['smtp_user'];
        $pass   = $settings['smtp_pass'] ?? '';
        $secure = strtolower($settings['smtp_secure'] ?? 'tls');
        $fromEmail = $user;

        $scheme = $secure === 'ssl' ? 'ssl://' : '';

        $conn = @stream_socket_client(
            $scheme . $host . ':' . $port,
            $errno,
            $errstr,
            15,
            STREAM_CLIENT_CONNECT
        );

        if (!$conn) {
            error_log("Mailer SMTP: falha ao conectar em {$host}:{$port} — {$errstr}");
            return false;
        }

        try {
            self::expect($conn, '220');
            self::command($conn, "EHLO " . self::domainFromUrl(), '250');

            if ($secure === 'tls') {
                self::command($conn, "STARTTLS", '220');
                if (!@stream_socket_enable_crypto($conn, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                    throw new \RuntimeException('Falha ao iniciar TLS');
                }
                self::command($conn, "EHLO " . self::domainFromUrl(), '250');
            }

            self::command($conn, "AUTH LOGIN", '334');
            self::command($conn, base64_encode($user), '334');
            self::command($conn, base64_encode($pass), '235');

            self::command($conn, "MAIL FROM:<{$fromEmail}>", '250');
            self::command($conn, "RCPT TO:<{$to}>", ['250', '251']);
            self::command($conn, "DATA", '354');

            $headers   = [];
            $headers[] = 'MIME-Version: 1.0';
            $headers[] = 'Content-Type: text/plain; charset=UTF-8';
            $headers[] = 'From: ' . self::encodeHeader($fromName) . ' <' . $fromEmail . '>';
            $headers[] = 'To: <' . $to . '>';
            $headers[] = 'Subject: ' . self::encodeHeader($subject);
            if ($replyTo !== '') {
                $headers[] = 'Reply-To: ' . $replyTo;
            }
            $headers[] = 'Date: ' . date('r');

            // Ponto (.) sozinho numa linha do corpo precisa virar ".." (regra do protocolo SMTP)
            $escapedBody = preg_replace('/\r\n|\r|\n/', "\r\n", $body);
            $escapedBody = preg_replace('/^\./m', '..', $escapedBody);

            $message = implode("\r\n", $headers) . "\r\n\r\n" . $escapedBody . "\r\n.";
            self::command($conn, $message, '250');
            self::command($conn, "QUIT", '221');

            fclose($conn);
            return true;
        } catch (\Throwable $e) {
            error_log('Mailer SMTP: ' . $e->getMessage());
            if (is_resource($conn)) {
                fclose($conn);
            }
            return false;
        }
    }

    private static function command($conn, string $line, $expectedCode): void
    {
        fwrite($conn, $line . "\r\n");
        self::expect($conn, $expectedCode);
    }

    private static function expect($conn, $expectedCode): void
    {
        $response = '';
        while ($line = fgets($conn, 515)) {
            $response .= $line;
            // linhas de continuação têm um hífen depois do código (ex: "250-")
            if (isset($line[3]) && $line[3] === ' ') {
                break;
            }
        }

        $codes = is_array($expectedCode) ? $expectedCode : [$expectedCode];
        $matched = false;
        foreach ($codes as $code) {
            if (strpos($response, $code) === 0) {
                $matched = true;
                break;
            }
        }

        if (!$matched) {
            throw new \RuntimeException('Resposta SMTP inesperada: ' . trim($response));
        }
    }

    private static function encodeHeader(string $text): string
    {
        return '=?UTF-8?B?' . base64_encode($text) . '?=';
    }

    private static function domainFromUrl(): string
    {
        $host = parse_url(BASE_URL, PHP_URL_HOST);
        return $host ?: 'localhost';
    }
}
