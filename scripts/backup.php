<?php
/**
 * Script de backup automático do banco de dados.
 *
 * Como usar: crie um Cron Job no cPanel (Advanced > Cron Jobs) que rode
 * este arquivo uma vez por dia. O comando é algo como:
 *
 *   php /home/SEU_USUARIO/public_html/scripts/backup.php
 *
 * (ajuste o caminho conforme onde você subiu o projeto — o cPanel mostra
 * o caminho completo quando você adiciona o Cron Job pela interface).
 *
 * Os backups ficam salvos em /storage/backups, fora da pasta pública,
 * e o script mantém apenas os últimos 14 dias automaticamente.
 *
 * Este script só pode ser executado por linha de comando (CLI), nunca
 * pelo navegador — por segurança.
 */

if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    die('Acesso negado.');
}

require dirname(__DIR__) . '/config/config.php';
require dirname(__DIR__) . '/app/Core/helpers.php';

spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    if (strpos($class, $prefix) !== 0) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file = ROOT_PATH . '/app/' . str_replace('\\', '/', $relative) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

use App\Core\BackupService;

$backupDir = ROOT_PATH . '/storage/backups';

try {
    $file = BackupService::saveToFile($backupDir, 14);
    echo "Backup criado com sucesso: {$file}\n";
} catch (\Throwable $e) {
    fwrite(STDERR, "Erro ao gerar backup: " . $e->getMessage() . "\n");
    exit(1);
}
