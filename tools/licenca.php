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
$codigo = dirname(__DIR__) . '/app/Core/License.php';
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
    $publica = openssl_pkey_get_details($par)['key'];
    $fonte = preg_replace_callback("/private const PUBLIC_KEY = '[^']*';/", fn() => "private const PUBLIC_KEY = '{$publica}';", file_get_contents($codigo), 1, $trocas);
    if ($trocas !== 1 || file_put_contents($codigo, $fonte) === false) {
        unlink($privada);
        exit("Não consegui gravar a chave pública em {$codigo}.\n");
    }
    echo "Chave privada (guarde com cuidado e faça cópia): {$privada}\nChave pública gravada em: {$codigo}\n";
    echo "A partir de agora o site pede licença. Gere a do seu próprio domínio também.\n";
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
