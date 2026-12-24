<?php

namespace App\Controllers\Admin;

use App\Core\AdminController;
use App\Core\BackupService;

class BackupAdminController extends AdminController
{
    protected string $section = 'backups';

    private function dir(): string
    {
        return ROOT_PATH . '/storage/backups';
    }

    public function index(): void
    {
        $files = glob($this->dir() . '/backup-*.sql') ?: [];
        rsort($files);

        $backups = array_map(function ($path) {
            return [
                'name' => basename($path),
                'size' => round(filesize($path) / 1024, 1) . ' KB',
                'date' => date('d/m/Y H:i', filemtime($path)),
            ];
        }, $files);

        $this->view('backups/index', ['backups' => $backups]);
    }

    public function create(): void
    {
        try {
            BackupService::saveToFile($this->dir(), 14);
            $this->flash('success', 'Backup gerado com sucesso.');
        } catch (\Throwable $e) {
            $this->flash('error', 'Erro ao gerar backup: ' . $e->getMessage());
        }

        $this->redirect('/admin/backups');
    }

    public function download(string $filename): void
    {
        // impede acessar qualquer arquivo fora da pasta de backups
        $safeName = basename($filename);
        $path = $this->dir() . '/' . $safeName;

        if (!preg_match('/^backup-[\d\-]+\.sql$/', $safeName) || !file_exists($path)) {
            http_response_code(404);
            die('Backup não encontrado.');
        }

        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="' . $safeName . '"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit;
    }
}
