<?php

namespace App\Controllers\Admin;

use App\Core\AdminController;
use App\Core\Uploader;
use App\Models\Testimonial;

class TestimonialAdminController extends AdminController
{
    protected string $section = 'depoimentos';

    public function index(): void
    {
        $this->view('testimonials/index', ['items' => Testimonial::all()]);
    }

    public function store(): void
    {
        $avatar = Uploader::handle('avatar');

        Testimonial::create([
            'name'       => trim($_POST['name'] ?? ''),
            'rating'     => max(1, min(5, (int) ($_POST['rating'] ?? 5))),
            'comment'    => trim($_POST['comment'] ?? ''),
            'avatar'     => $avatar,
            'sort_order' => (int) ($_POST['sort_order'] ?? 0),
        ]);

        $this->flash('success', 'Depoimento adicionado.');
        $this->redirect('/admin/depoimentos');
    }

    public function edit(string $id): void
    {
        $item = Testimonial::find((int) $id);
        if (!$item) {
            $this->redirect('/admin/depoimentos');
            return;
        }
        $this->view('testimonials/form', ['item' => $item]);
    }

    public function update(string $id): void
    {
        $item = Testimonial::find((int) $id);
        if (!$item) {
            $this->redirect('/admin/depoimentos');
            return;
        }

        $avatar = Uploader::handle('avatar') ?? $item['avatar'];

        Testimonial::update((int) $id, [
            'name'       => trim($_POST['name'] ?? ''),
            'rating'     => max(1, min(5, (int) ($_POST['rating'] ?? 5))),
            'comment'    => trim($_POST['comment'] ?? ''),
            'avatar'     => $avatar,
            'sort_order' => (int) ($_POST['sort_order'] ?? 0),
        ]);

        $this->flash('success', 'Depoimento atualizado.');
        $this->redirect('/admin/depoimentos');
    }

    public function delete(string $id): void
    {
        Testimonial::delete((int) $id);
        $this->flash('success', 'Depoimento removido.');
        $this->redirect('/admin/depoimentos');
    }
}
