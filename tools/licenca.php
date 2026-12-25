<?php
// Gerador de licenças. Use só no SEU computador ou servidor, nunca no do cliente.
//   php tools/licenca.php criar-chaves
//   php tools/licenca.php gerar dominiodocliente.com.br [dias]
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$casa = getenv('HOME') ?: getenv('USERPROFILE') ?: exit("Não achei a pasta do usuário.\n");
$privada = $casa . '/licenca-chave-privada.pem';
$publica = dirname(__DIR__) . '/app/Core/license_public.pem';
[, $comando, $dominio, $dias] = array_pad($argv, 4, null);

if ($comando === 'criar-chaves') {
    if (is_file($privada)) {
        exit("Já existe uma chave privada em {$privada}. Não vou sobrescrever.\n");
    }
    $opcoes = ['private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA];
    $cnf = dirname(PHP_BINARY) . '/extras/ssl/openssl.cnf';
    if (is_file($cnf)) {
        $opcoes['config'] = $cnf;
    }
    $par = openssl_pkey_new($opcoes);
    if (!$par || !openssl_pkey_export($par, $pem, null, $opcoes)) {
        exit('Falha no OpenSSL: ' . openssl_error_string() . "\n");
    }
    file_put_contents($privada, $pem);
    @chmod($privada, 0600);
    file_put_contents($publica, openssl_pkey_get_details($par)['key']);
    echo "Chave privada (guarde com cuidado e faça cópia): {$privada}\nChave pública: {$publica}\n";
    echo "A partir de agora o painel pede licença. Gere a do seu próprio site também.\n";
} elseif ($comando === 'gerar' && $dominio) {
    $pem = @file_get_contents($privada) ?: exit("Rode primeiro: php tools/licenca.php criar-chaves\n");
    $dominio = preg_replace(['#^https?://#', '#[:/].*$#', '#^www\.#'], '', strtolower(trim($dominio)));
    $dados = ['domain' => $dominio, 'expires' => $dias ? date('Y-m-d', strtotime('+' . (int) $dias . ' days')) : null];
    $base = fn(string $v) => rtrim(strtr(base64_encode($v), '+/', '-_'), '=');
    $corpo = $base(json_encode($dados));
    openssl_sign($corpo, $assinatura, $pem, OPENSSL_ALGO_SHA256) ?: exit("Falha ao assinar.\n");
    echo "Licença para {$dominio}" . ($dados['expires'] ? " até {$dados['expires']}" : ' (sem vencimento)') . ":\n\n";
    echo $corpo . '.' . $base($assinatura) . "\n";
} else {
    echo "Uso:\n  php tools/licenca.php criar-chaves\n  php tools/licenca.php gerar dominio.com.br [dias]\n";
}
