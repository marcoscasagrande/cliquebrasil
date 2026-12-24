<?php

namespace App\Controllers\Admin;

use App\Core\AdminController;
use App\Core\Uploader;
use App\Models\TeamMember;

class TeamAdminController extends AdminController
{
    protected string $section = 'equipe';

    public function index(): void
    {
        $this->view('team/index', ['members' => TeamMember::all()]);
    }

    public function create(): void
    {
        $this->view('team/form', ['member' => null]);
    }

    public function store(): void
    {
        $photo = Uploader::handle('photo');

        TeamMember::create([
            'name'       => trim($_POST['name'] ?? ''),
            'role'       => trim($_POST['role'] ?? ''),
            'photo'      => $photo,
            'bio'        => trim($_POST['bio'] ?? ''),
            'link_url'   => trim($_POST['link_url'] ?? ''),
            'sort_order' => (int) ($_POST['sort_order'] ?? 0),
        ]);

        $this->log('adicionou "' . trim($_POST['name'] ?? '') . '" à equipe');
        $this->flash('success', 'Membro da equipe adicionado.');
        $this->redirect('/admin/equipe');
    }

    public function edit(string $id): void
    {
        $member = TeamMember::find((int) $id);
        if (!$member) {
            $this->redirect('/admin/equipe');
            return;
        }
        $this->view('team/form', ['member' => $member]);
    }

    public function update(string $id): void
    {
        $member = TeamMember::find((int) $id);
        if (!$member) {
            $this->redirect('/admin/equipe');
            return;
        }

        $photo = Uploader::handle('photo') ?? $member['photo'];

        TeamMember::update((int) $id, [
            'name'       => trim($_POST['name'] ?? ''),
            'role'       => trim($_POST['role'] ?? ''),
            'photo'      => $photo,
            'bio'        => trim($_POST['bio'] ?? ''),
            'link_url'   => trim($_POST['link_url'] ?? ''),
            'sort_order' => (int) ($_POST['sort_order'] ?? 0),
        ]);

        $this->log('editou "' . trim($_POST['name'] ?? '') . '" na equipe');
        $this->flash('success', 'Membro da equipe atualizado.');
        $this->redirect('/admin/equipe');
    }

    public function delete(string $id): void
    {
        $member = TeamMember::find((int) $id);
        TeamMember::delete((int) $id);
        $this->log('removeu "' . ($member['name'] ?? $id) . '" da equipe');
        $this->flash('success', 'Membro removido.');
        $this->redirect('/admin/equipe');
    }
}
