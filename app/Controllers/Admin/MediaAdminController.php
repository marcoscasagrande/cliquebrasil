<?php

namespace App\Controllers\Admin;

use App\Core\AdminController;
use App\Core\Database;
use App\Core\Uploader;

class MediaAdminController extends AdminController
{
    protected string $section = 'midia';

    private const PER_PAGE = 48;

    /** Tabelas onde uma imagem pode estar em uso */
    private const TABLES = ['posts', 'pages', 'post_images', 'settings', 'team_members', 'suppliers',
        'testimonials', 'banners', 'featured_items', 'admin_users', 'attachments'];

    public function index(): void
    {
        $search = strtolower(trim($_GET['busca'] ?? ''));
        $files = glob(UPLOADS_PATH . '/*.{jpg,jpeg,png,webp,gif,JPG,JPEG,PNG}', GLOB_BRACE) ?: [];
        if ($search !== '') {
            $files = array_values(array_filter($files, fn($f) => str_contains(strtolower(basename($f)), $search)));
        }
        usort($files, fn($a, $b) => filemtime($b) <=> filemtime($a));
        $page = max(1, (int) ($_GET['pagina'] ?? 1));

        $this->view('media/index', [
            'files'      => array_map('basename', array_slice($files, ($page - 1) * self::PER_PAGE, self::PER_PAGE)),
            'total'      => count($files),
            'page'       => $page,
            'totalPages' => max(1, (int) ceil(count($files) / self::PER_PAGE)),
            'search'     => $search,
        ]);
    }

    /** Envio por arrastar/colar ou pelo construtor de blocos; responde em JSON */
    public function upload(): void
    {
        header('Content-Type: application/json');
        $paths = Uploader::handleMultiple('media');
        if ($paths) {
            $this->log('enviou ' . count($paths) . ' imagem(ns) para a biblioteca');
        }
        echo json_encode(['paths' => $paths]);
    }

    public function delete(): void
    {
        $name = basename((string) ($_POST['file'] ?? ''));
        $path = UPLOADS_PATH . '/' . $name;
        if (!preg_match('/\.(jpe?g|png|webp|gif)$/i', $name) || !is_file($path)) {
            $this->flash('error', 'Arquivo não encontrado.');
        } elseif ($this->inUse($name)) {
            $this->flash('error', 'Essa imagem está em uso no site (ou não deu para conferir), então não foi apagada.');
        } else {
            unlink($path);
            $this->log('apagou a imagem ' . $name);
            $this->flash('success', 'Imagem apagada.');
        }
        $this->redirect('/admin/midia');
    }

    /** Na dúvida, considera em uso */
    private function inUse(string $name): bool
    {
        try {
            foreach (self::TABLES as $table) {
                foreach (Database::pdo()->query("SELECT * FROM {$table}") as $row) {
                    foreach ($row as $value) {
                        if (!is_string($value)) {
                            continue;
                        }
                        if (str_contains($value, $name)) {
                            return true;
                        }
                        // Páginas em blocos guardam o conteúdo codificado
                        if (preg_match('/^<!--blocos:(.+)-->$/', $value, $m) && str_contains(str_replace('\\/', '/', (string) base64_decode($m[1])), $name)) {
                            return true;
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            return true;
        }
        return false;
    }
}
