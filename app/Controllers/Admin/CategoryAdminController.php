<?php

namespace App\Controllers\Admin;

use App\Core\AdminController;
use App\Models\Category;

class CategoryAdminController extends AdminController
{
    protected string $section = 'categorias';

    public function index(): void
    {
        $categories = array_map(function ($cat) {
            $cat['post_count'] = Category::postCount($cat['id']);
            return $cat;
        }, Category::all());

        $this->view('categories/index', ['categories' => $categories]);
    }

    public function store(): void
    {
        $name = trim($_POST['name'] ?? '');
        if ($name === '') {
            $this->flash('error', 'Digite um nome para a categoria.');
            $this->redirect('/admin/categorias');
            return;
        }

        $slug = $this->slugify($name);
        if (Category::slugExists($slug)) {
            $slug .= '-' . substr(uniqid(), -4);
        }

        Category::create($name, $slug);
        $this->flash('success', 'Categoria criada.');
        $this->redirect('/admin/categorias');
    }

    public function delete(string $id): void
    {
        Category::delete((int) $id);
        $this->flash('success', 'Categoria removida. Os posts que estavam nela continuam publicados, só ficaram sem categoria.');
        $this->redirect('/admin/categorias');
    }

    private function slugify(string $text): string
    {
        $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text) ?: $text;
        $text = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $text), '-'));
        return $text ?: 'categoria';
    }
}
