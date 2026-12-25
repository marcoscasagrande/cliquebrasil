<?php
/**
 * Instalador. Só é carregado enquanto config/config.php não existe
 * (ver public/index.php); depois da instalação ele deixa de responder.
 */

$raiz = dirname(__DIR__);
$schema = $raiz . '/database/schema.sql';
$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
$host = preg_replace('/[^A-Za-z0-9.\-:\[\]]/', '', $_SERVER['HTTP_HOST'] ?? 'localhost');

$campos = [
    'db_host' => ['Servidor do banco', 'text', 'localhost'],
    'db_name' => ['Nome do banco (já criado, vazio)', 'text', ''],
    'db_user' => ['Usuário do banco', 'text', ''],
    'db_pass' => ['Senha do banco', 'password', ''],
    'site_name' => ['Nome do site', 'text', ''],
    'base_url' => ['Endereço do site', 'url', ($https ? 'https://' : 'http://') . $host],
    'admin_name' => ['Seu nome', 'text', ''],
    'admin_email' => ['Seu e-mail', 'email', ''],
    'admin_user' => ['Usuário do painel', 'text', ''],
    'admin_pass' => ['Senha do painel (mínimo 8 caracteres)', 'password', ''],
];

$valor = [];
foreach ($campos as $nome => [, , $padrao]) {
    $valor[$nome] = is_string($_POST[$nome] ?? null) ? $_POST[$nome] : $padrao;
    if (strpos($nome, 'pass') === false) {
        $valor[$nome] = trim($valor[$nome]);
    }
}

$erro = null;
$pronto = false;

if (!is_file($schema)) {
    $erro = 'Falta o arquivo database/schema.sql no pacote do sistema.';
} elseif (!is_writable($raiz . '/config')) {
    $erro = 'A pasta config precisa de permissão de escrita.';
} elseif (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (in_array('', array_diff_key($valor, ['db_pass' => 1]), true)) {
        $erro = 'Preencha todos os campos.';
    } elseif (strlen($valor['admin_pass']) < 8) {
        $erro = 'A senha do painel precisa de pelo menos 8 caracteres.';
    } elseif (!filter_var($valor['base_url'], FILTER_VALIDATE_URL) || !preg_match('#^https?://#', $valor['base_url'])) {
        $erro = 'O endereço do site precisa começar com http:// ou https://';
    } elseif (preg_match('/[;=]/', $valor['db_host'] . $valor['db_name'])) {
        $erro = 'O servidor e o nome do banco não podem ter ";" nem "=".';
    } else {
        $erro = bh_instalar($raiz, $schema, $valor);
        $pronto = $erro === null;
    }
}

/** Cria as tabelas, os registros iniciais e o config.php. Devolve a mensagem de erro, ou null. */
function bh_instalar(string $raiz, string $schema, array $v): ?string
{
    try {
        $pdo = new PDO("mysql:host={$v['db_host']};dbname={$v['db_name']};charset=utf8mb4", $v['db_user'], $v['db_pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
    } catch (PDOException $e) {
        return 'Não consegui conectar. Confira o nome do banco, o usuário e a senha.';
    }

    // Nunca escreve por cima de um banco que já tem coisas
    if ($pdo->query('SHOW TABLES')->fetch()) {
        return 'Este banco já tem tabelas. Crie um banco vazio para a instalação.';
    }

    try {
        $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
        foreach (preg_split('/;\s*\n\s*\n/', (string) file_get_contents($schema)) as $comando) {
            if (trim($comando) !== '') {
                $pdo->exec($comando);
            }
        }
        // A política de privacidade vem com um marcador no lugar do nome do site
        $pdo->prepare("UPDATE pages SET content = REPLACE(content, '{SITE}', ?), meta_description = REPLACE(meta_description, '{SITE}', ?)")
            ->execute([htmlspecialchars($v['site_name']), $v['site_name']]);
        $pdo->prepare('INSERT INTO settings (id, site_name) VALUES (1, ?)')->execute([$v['site_name']]);
        $pagina = $pdo->prepare("INSERT INTO pages (slug, title, is_system, status) VALUES (?, ?, 1, 'published')");
        foreach (['index' => $v['site_name'], 'empresa' => 'Sobre', 'contato' => 'Contato'] as $slug => $titulo) {
            $pagina->execute([$slug, $titulo]);
        }
        $pdo->prepare("INSERT INTO admin_users (name, username, email, password_hash, role) VALUES (?, ?, ?, ?, 'master')")
            ->execute([$v['admin_name'], $v['admin_user'], $v['admin_email'], password_hash($v['admin_pass'], PASSWORD_DEFAULT)]);
        $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');

        $constantes = [
            'APP_ENV' => 'production',
            'DB_HOST' => $v['db_host'], 'DB_NAME' => $v['db_name'], 'DB_USER' => $v['db_user'], 'DB_PASS' => $v['db_pass'],
            'BASE_URL' => rtrim($v['base_url'], '/'),
            'SESSION_NAME' => 'site_' . bin2hex(random_bytes(4)),
        ];
        $config = "<?php\n\ndate_default_timezone_set('America/Sao_Paulo');\n\n";
        foreach ($constantes as $nome => $conteudo) {
            $config .= "define('{$nome}', " . var_export($conteudo, true) . ");\n";
        }
        $config .= "\ndefine('ROOT_PATH', dirname(__DIR__));\ndefine('UPLOADS_PATH', ROOT_PATH . '/public/uploads');\n";
        if (file_put_contents($raiz . '/config/config.php', $config, LOCK_EX) === false) {
            throw new RuntimeException('config');
        }
        @chmod($raiz . '/config/config.php', 0640);
    } catch (Throwable $e) {
        // O banco estava vazio, então dá para desfazer e tentar de novo
        $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
        foreach ($pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN) as $tabela) {
            $pdo->exec('DROP TABLE `' . str_replace('`', '``', $tabela) . '`');
        }
        error_log('Instalador: ' . $e->getMessage());
        return 'A instalação falhou e foi desfeita. O detalhe está no log de erros do servidor.';
    }
    return null;
}

$h = fn(string $s) => htmlspecialchars($s, ENT_QUOTES);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex">
<title>Instalação</title>
<style>
  body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: #0B1F4D; font-family: system-ui, sans-serif; padding: 20px; }
  main { background: #fff; border-radius: 16px; padding: 32px; width: 100%; max-width: 420px; box-sizing: border-box; }
  label { display: block; font-size: .85rem; font-weight: 600; margin-top: 12px; }
  input { width: 100%; box-sizing: border-box; padding: 10px; margin-top: 4px; border: 1px solid #cbd5e1; border-radius: 8px; font: inherit; }
  button, .botao { display: block; width: 100%; box-sizing: border-box; margin-top: 22px; padding: 12px; border: 0; border-radius: 8px; background: #2563EB; color: #fff; font: inherit; font-weight: 600; text-align: center; text-decoration: none; cursor: pointer; }
  .erro { background: #FEE2E2; color: #991B1B; border-radius: 8px; padding: 12px; }
</style>
</head>
<body>
<main>
<?php if ($pronto): ?>
  <h1>Instalado</h1>
  <p>Agora entre no painel com o usuário que você criou.</p>
  <a class="botao" href="<?= $h(rtrim($valor['base_url'], '/')) ?>/admin">Entrar no painel</a>
<?php else: ?>
  <h1>Instalação do Markev</h1>
  <?php if ($erro): ?><p class="erro"><?= $h($erro) ?></p><?php endif; ?>
  <form method="POST">
    <?php foreach ($campos as $nome => [$rotulo, $tipo]): ?>
      <label><?= $h($rotulo) ?>
        <input type="<?= $tipo ?>" name="<?= $nome ?>" value="<?= $tipo === 'password' ? '' : $h($valor[$nome]) ?>"<?= $nome === 'db_pass' ? '' : ' required' ?>>
      </label>
    <?php endforeach; ?>
    <button type="submit">Instalar</button>
  </form>
<?php endif; ?>
</main>
</body>
</html>
