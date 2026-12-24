<?php

namespace App\Core;

use App\Models\Setting;

/**
 * Controller base do site público.
 * Toda página é renderizada dentro do layout.php,
 * que por sua vez inclui partials/header.php e partials/footer.php.
 */
class Controller
{
    protected function view(string $view, array $data = []): void
    {
        $data['settings'] = Setting::get();
        extract($data);
        $viewFile = ROOT_PATH . '/app/Views/' . $view . '.php';

        if (!file_exists($viewFile)) {
            die("View não encontrada: {$view}");
        }

        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        Analytics::track($path);

        // $content é capturado para ser injetado no layout
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        require ROOT_PATH . '/app/Views/layout.php';
    }

    public function renderNotFound(): void
    {
        $this->view('404');
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . BASE_URL . $path);
        exit;
    }
}
