<?php

namespace App\Controllers\Admin;

use App\Core\AdminController;
use App\Core\Uploader;
use App\Models\Banner;

class BannerAdminController extends AdminController
{
    protected string $section = 'banners';

    public function index(): void
    {
        $this->view('banners/index', ['banners' => Banner::all()]);
    }

    public function store(): void
    {
        $image = Uploader::handle('image');

        if (!$image) {
            $this->flash('error', 'Envie uma imagem válida (JPG, PNG ou WEBP).');
            $this->redirect('/admin/banners');
            return;
        }

        Banner::create([
            'image'      => $image,
            'title'      => trim($_POST['title'] ?? ''),
            'subtitle'   => trim($_POST['subtitle'] ?? ''),
            'link_url'   => trim($_POST['link_url'] ?? ''),
            'zone'       => $this->validZone($_POST['zone'] ?? 'hero'),
            'sort_order' => (int) ($_POST['sort_order'] ?? 0),
        ]);

        $this->log('criou um banner da home');
        $this->flash('success', 'Banner adicionado.');
        $this->redirect('/admin/banners');
    }

    public function update(string $id): void
    {
        $banner = Banner::find((int) $id);
        if (!$banner) {
            $this->redirect('/admin/banners');
            return;
        }

        $image = Uploader::handle('image') ?? $banner['image'];

        Banner::update((int) $id, [
            'image'      => $image,
            'title'      => trim($_POST['title'] ?? ''),
            'subtitle'   => trim($_POST['subtitle'] ?? ''),
            'link_url'   => trim($_POST['link_url'] ?? ''),
            'zone'       => $this->validZone($_POST['zone'] ?? 'hero'),
            'sort_order' => (int) ($_POST['sort_order'] ?? 0),
        ]);

        $this->log('editou um banner da home');
        $this->flash('success', 'Banner atualizado.');
        $this->redirect('/admin/banners');
    }

    private function validZone(string $zone): string
    {
        return array_key_exists($zone, Banner::ZONES) ? $zone : 'hero';
    }

    public function toggleActive(string $id): void
    {
        Banner::toggleActive((int) $id);
        $this->log('ativou/desativou um banner da home');
        $this->flash('success', 'Status do banner atualizado.');
        $this->redirect('/admin/banners');
    }

    public function delete(string $id): void
    {
        Banner::delete((int) $id);
        $this->log('excluiu um banner da home');
        $this->flash('success', 'Banner removido.');
        $this->redirect('/admin/banners');
    }
}
