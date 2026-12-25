<?php
/**
 * Copie este arquivo para config/config.php e preencha com os seus dados.
 * O config.php real NUNCA deve ir para o Git.
 */

date_default_timezone_set('America/Sao_Paulo');

define('APP_ENV', 'production'); // 'development' mostra o erro de conexão na tela

define('DB_HOST', 'localhost');
define('DB_NAME', 'nome_do_banco');
define('DB_USER', 'usuario_do_banco');
define('DB_PASS', 'senha_do_banco');

define('BASE_URL', 'https://seudominio.com.br'); // sem barra no final
define('SESSION_NAME', 'cliquebrasil_sessao');

define('ROOT_PATH', dirname(__DIR__));
define('UPLOADS_PATH', ROOT_PATH . '/public/uploads');
