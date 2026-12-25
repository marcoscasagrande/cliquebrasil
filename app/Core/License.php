<?php

namespace App\Core;

/**
 * Licença por domínio. A chave é assinada (RSA) com a chave privada do vendedor,
 * que nunca vai junto com o sistema; aqui só existe a chave pública, que confere.
 *
 * Enquanto PUBLIC_KEY estiver vazia, a trava fica desligada. Depois de
 * "php tools/licenca.php criar-chaves", o site inteiro só funciona com uma
 * chave válida para o domínio.
 */
class License
{
    private const PUBLIC_KEY = '-----BEGIN PUBLIC KEY-----
MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAteDFlHweViQfPS/dHXc6
ZQ2yrsC+HdTsDalfNV27F//EiZTbFKXpTbTh4m7eRaQ+NtL71FyES0u/YKUZ+MrD
C8GRiFp9/TQRa3r36FqE3Ab3MzHoKvQIbHFb6Y5+xIeGlW4sS3FhBbfkumE5FGrB
mpvEmWAeXVPJcjruu2B6Ld5wX7UjxJUT6Js3CVAEMBtTAFhmri6BIC2Cj2WE1rbt
vilYN+niQCdWh/wgifuV0jjlPkdS3CK2Uqgqk0V8B5vo2lxy/CBN3C225fP/GQap
sU4RvFzoQLvPqyeYP8LjSjrOMWPsVm7ySHEXI/G27pAFl0OMr62+CCt6NSLG3YoZ
+QIDAQAB
-----END PUBLIC KEY-----
';
    private const KEY_FILE = ROOT_PATH . '/storage/license.key';

    public static function enabled(): bool
    {
        return self::PUBLIC_KEY !== '';
    }

    public static function host(?string $host = null): string
    {
        $host = strtolower(trim($host ?? ($_SERVER['HTTP_HOST'] ?? '')));
        $host = preg_replace('#^https?://#', '', $host);
        $host = preg_replace('#[:/].*$#', '', $host);
        return preg_replace('#^www\.#', '', $host);
    }

    /** @return array{ok:bool,message:string,domain?:string,expires?:?string} */
    public static function check(string $key, ?string $publicKey = null, ?string $host = null): array
    {
        $publicKey = $publicKey ?? self::PUBLIC_KEY;
        $parts = explode('.', trim($key));
        if (count($parts) !== 2) {
            return ['ok' => false, 'message' => 'Chave de licença ausente ou incompleta.'];
        }
        $decode = fn(string $v) => (string) base64_decode(strtr($v, '-_', '+/'));
        if (@openssl_verify($parts[0], $decode($parts[1]), $publicKey, OPENSSL_ALGO_SHA256) !== 1) {
            return ['ok' => false, 'message' => 'Chave de licença inválida.'];
        }
        $data = json_decode($decode($parts[0]), true);
        $domain = self::host((string) ($data['domain'] ?? ''));
        if ($domain === '' || $domain !== self::host($host)) {
            return ['ok' => false, 'message' => "Esta chave é do domínio {$domain}, e não deste."];
        }
        $expires = $data['expires'] ?? null;
        if ($expires && $expires < date('Y-m-d')) {
            return ['ok' => false, 'message' => 'A licença venceu em ' . date('d/m/Y', strtotime($expires)) . '.'];
        }
        return ['ok' => true, 'message' => 'Licença ativa.', 'domain' => $domain, 'expires' => $expires];
    }

    public static function status(): array
    {
        return self::check((string) @file_get_contents(self::KEY_FILE));
    }

    public static function valid(): bool
    {
        return !self::enabled() || self::status()['ok'];
    }

    public static function save(string $key): array
    {
        $result = self::check($key);
        if ($result['ok'] && file_put_contents(self::KEY_FILE, trim($key), LOCK_EX) === false) {
            return ['ok' => false, 'message' => 'Não foi possível gravar em storage/. Confira a permissão da pasta.'];
        }
        return $result;
    }
}
