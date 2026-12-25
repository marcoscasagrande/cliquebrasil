<?php

namespace App\Controllers\Admin;

use App\Core\AdminController;
use App\Core\SiteTheme;
use App\Models\Setting;

class ThemeAdminController extends AdminController
{
    protected string $section = 'configuracoes';

    public function index(): void
    {
        $this->view('themes/index', [
            'temas' => SiteTheme::all(),
            'atual' => SiteTheme::current(Setting::get())['slug'],
        ]);
    }

    public function install(): void
    {
        $arquivo = $_FILES['modelo'] ?? null;
        $ok = $arquivo && $arquivo['error'] === UPLOAD_ERR_OK && $arquivo['size'] <= 100000
            && SiteTheme::install($arquivo['name'], (string) file_get_contents($arquivo['tmp_name']));

        if ($ok) {
            $this->log('instalou um modelo de site');
            $this->flash('success', 'Modelo instalado. Agora é só ativar.');
        } else {
            $this->flash('error', 'Arquivo de modelo inválido ou com o mesmo nome de um modelo do sistema.');
        }
        $this->redirect('/admin/modelos');
    }

    public function activate(): void
    {
        $tema = SiteTheme::all()[$_POST['theme'] ?? ''] ?? null;
        if (!$tema) {
            $this->flash('error', 'Modelo não encontrado.');
            $this->redirect('/admin/modelos');
        }

        $estilo = !empty($_POST['aplicar_estilo']) ? $tema['cores'] + $tema['fontes'] : [];
        Setting::applyTheme($tema['slug'], $estilo);

        $this->log('ativou o modelo de site "' . $tema['nome'] . '"');
        $this->flash('success', 'Modelo "' . $tema['nome'] . '" ativado.');
        $this->redirect('/admin/modelos');
    }
}
