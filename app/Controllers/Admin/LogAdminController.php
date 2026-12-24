<?php

namespace App\Controllers\Admin;

use App\Core\AdminController;
use App\Models\ActionLog;

class LogAdminController extends AdminController
{
    protected string $section = 'logs';

    public function index(): void
    {
        $page = max(1, (int) ($_GET['pagina'] ?? 1));
        $perPage = 30;

        $this->view('logs/index', [
            'logs'       => ActionLog::paginate($page, $perPage),
            'page'       => $page,
            'totalPages' => max(1, (int) ceil(ActionLog::countAll() / $perPage)),
        ]);
    }
}
