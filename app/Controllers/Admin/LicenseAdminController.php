<?php

namespace App\Controllers\Admin;

use App\Core\AdminController;
use App\Core\License;

class LicenseAdminController extends AdminController
{
    protected bool $requiresLicense = false;

    public function index(): void
    {
        $this->view('license', [
            'enabled' => License::enabled(),
            'status'  => License::enabled() ? License::status() : null,
            'host'    => License::host(),
        ]);
    }

    public function save(): void
    {
        $result = License::save((string) ($_POST['license_key'] ?? ''));
        $this->flash($result['ok'] ? 'success' : 'error', $result['message']);
        $this->redirect('/admin/licenca');
    }
}
