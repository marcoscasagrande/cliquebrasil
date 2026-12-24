<?php

namespace App\Controllers\Admin;

use App\Core\AdminController;
use App\Core\SiteDiagnosticsService;
use App\Models\SiteDiagnosticsLog;
use App\Models\Setting;

class DiagnosticsAdminController extends AdminController
{
    protected string $section = 'diagnostico';

    public function index(): void
    {
        $settings = Setting::get();
        if (empty($settings['diagnostics_cron_token'])) {
            $novoToken = bin2hex(random_bytes(16));
            \App\Core\Database::pdo()->prepare('UPDATE settings SET diagnostics_cron_token = ? WHERE id = 1')->execute([$novoToken]);
            $settings['diagnostics_cron_token'] = $novoToken;
        }

        $this->view('diagnostics/index', [
            'latest'  => SiteDiagnosticsLog::latest(),
            'history' => SiteDiagnosticsLog::recent(50),
            'cronUrl' => BASE_URL . '/cron/diagnostico?token=' . urlencode((string) $settings['diagnostics_cron_token']),
        ]);
    }

    public function runNow(): void
    {
        $service = new SiteDiagnosticsService();
        $service->run();
        $this->log('rodou o diagnóstico do site manualmente');
        $this->flash('success', 'Diagnóstico atualizado.');
        $this->redirect('/admin/diagnostico');
    }
}
