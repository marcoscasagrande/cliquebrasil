<?php

namespace App\Controllers\Admin;

use App\Core\AdminController;
use App\Core\Uploader;
use App\Models\FeaturedItem;

class FeaturedAdminController extends AdminController
{
    protected string $section = 'destaques';

    public function index(): void
    {
        $this->view('featured/index', ['items' => FeaturedItem::all()]);
    }

    public function store(): void
    {
        $image = Uploader::handle('image');

        FeaturedItem::create([
            'name'        => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'price'       => trim($_POST['price'] ?? ''),
            'image'       => $image,
            'image_alt'   => trim($_POST['image_alt'] ?? '') ?: null,
            'sort_order'  => (int) ($_POST['sort_order'] ?? 0),
        ]);

        $this->flash('success', 'Item adicionado à home.');
        $this->redirect('/admin/destaques');
    }

    public function edit(string $id): void
    {
        $item = FeaturedItem::find((int) $id);
        if (!$item) {
            $this->redirect('/admin/destaques');
            return;
        }
        $this->view('featured/form', ['item' => $item]);
    }

    public function update(string $id): void
    {
        $item = FeaturedItem::find((int) $id);
        if (!$item) {
            $this->redirect('/admin/destaques');
            return;
        }

        $image = Uploader::handle('image') ?? $item['image'];

        FeaturedItem::update((int) $id, [
            'name'        => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'price'       => trim($_POST['price'] ?? ''),
            'image'       => $image,
            'image_alt'   => trim($_POST['image_alt'] ?? '') ?: null,
            'sort_order'  => (int) ($_POST['sort_order'] ?? 0),
        ]);

        $this->flash('success', 'Item atualizado.');
        $this->redirect('/admin/destaques');
    }

    public function delete(string $id): void
    {
        FeaturedItem::delete((int) $id);
        $this->flash('success', 'Item removido.');
        $this->redirect('/admin/destaques');
    }
}
