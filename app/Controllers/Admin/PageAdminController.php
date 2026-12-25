<?php

namespace App\Controllers\Admin;

use App\Core\AdminController;
use App\Core\Uploader;
use App\Core\History;
use App\Core\Blocks;
use App\Core\Permissions;
use App\Core\Auth;
use App\Models\Page;
use App\Models\Attachment;

class PageAdminController extends AdminController
{
    protected string $section = 'paginas';

    /** Redator não mexe no que já está no ar */
    private function guardPublished(int $id): void
    {
        $page = Page::find($id);
        if (Permissions::draftOnly(Auth::user()) && $page && ($page['is_system'] || $page['status'] === 'published')) {
            $this->flash('error', 'Essa página já está no ar. Peça a um editor para alterá-la.');
            $this->redirect('/admin/paginas');
        }
    }

    private function statusFromForm(): string
    {
        return Permissions::draftOnly(Auth::user()) ? 'draft' : ($_POST['status'] ?? 'draft');
    }

    private function contentFromForm(): string
    {
        return Blocks::encode((string) ($_POST['blocks_json'] ?? '')) ?? ($_POST['content'] ?? '');
    }

    public function restore(string $id, string $version): void
    {
        $this->guardPublished((int) $id);
        $page = Page::find((int) $id);
        $old = History::all('page', (int) $id)[$version] ?? null;
        if ($page && !$page['is_system'] && $old) {
            History::save('page', (int) $id, $page, Auth::user()['name']);
            Page::update((int) $id, array_merge($page, array_intersect_key($old, array_flip(['title', 'subtitle', 'content']))));
            $this->log('restaurou uma versão da página "' . $page['title'] . '"');
            $this->flash('success', 'Versão restaurada.');
        }
        $this->redirect('/admin/paginas/' . (int) $id . '/editar');
    }

    /** Lista páginas do sistema + páginas customizadas */
    public function index(): void
    {
        $this->view('pages/index', [
            'systemPages' => Page::systemPages(),
            'customPages' => Page::customPages(),
        ]);
    }

    /** Formulário de edição de página do sistema (index / empresa / contato) */
    public function editSystem(string $id): void
    {
        $page = Page::find((int) $id);
        if (!$page || !$page['is_system']) {
            $this->redirect('/admin/paginas');
            return;
        }
        $this->view('pages/system_form', [
            'page'        => $page,
            'attachments' => Attachment::forEntity('page', (int) $id),
        ]);
    }

    public function updateSystem(string $id): void
    {
        $this->guardPublished((int) $id);
        $page = Page::find((int) $id);
        if (!$page || !$page['is_system']) {
            $this->redirect('/admin/paginas');
            return;
        }

        $heroImage = Uploader::handle('hero_image') ?? $page['hero_image'];

        Page::updateSystemPage((int) $id, [
            'title'            => trim($_POST['title'] ?? $page['title']),
            'subtitle'         => trim($_POST['subtitle'] ?? ''),
            'content'          => $_POST['content'] ?? '',
            'hero_image'       => $heroImage,
            'image_alt'        => trim($_POST['image_alt'] ?? '') ?: null,
            'meta_title'       => trim($_POST['meta_title'] ?? '') ?: null,
            'meta_description' => trim($_POST['meta_description'] ?? '') ?: null,
        ]);

        $this->log('editou a página de sistema "' . ($page['slug'] ?? $id) . '"');
        $this->flash('success', 'Página atualizada com sucesso.');
        $this->redirect('/admin/paginas');
    }

    /** Formulário de nova página customizada */
    public function create(): void
    {
        $this->view('pages/form', ['page' => null]);
    }

    public function store(): void
    {
        $slug = $this->slugify($_POST['title'] ?? '');

        if ($slug === '' || Page::slugExists($slug)) {
            $slug .= '-' . substr(uniqid(), -4);
        }

        $heroImage = Uploader::handle('hero_image');

        Page::create([
            'slug'             => $slug,
            'title'            => trim($_POST['title'] ?? ''),
            'subtitle'         => trim($_POST['subtitle'] ?? ''),
            'content'          => $this->contentFromForm(),
            'hero_image'       => $heroImage,
            'image_alt'        => trim($_POST['image_alt'] ?? '') ?: null,
            'meta_title'       => trim($_POST['meta_title'] ?? '') ?: null,
            'meta_description' => trim($_POST['meta_description'] ?? '') ?: null,
            'status'           => $this->statusFromForm(),
        ]);

        $this->log('criou a página "' . trim($_POST['title'] ?? '') . '"');
        $this->flash('success', 'Página criada com sucesso.');
        $this->redirect('/admin/paginas');
    }

    public function edit(string $id): void
    {
        $page = Page::find((int) $id);
        if (!$page || $page['is_system']) {
            $this->redirect('/admin/paginas');
            return;
        }
        $this->view('pages/form', [
            'page'        => $page,
            'attachments' => Attachment::forEntity('page', (int) $id),
        ]);
    }

    public function update(string $id): void
    {
        $this->guardPublished((int) $id);
        $page = Page::find((int) $id);
        if (!$page || $page['is_system']) {
            $this->redirect('/admin/paginas');
            return;
        }

        // Mantém o endereço já publicado: mudar o título não pode quebrar o link
        $slug = $page['slug'];
        if (trim($_POST['slug'] ?? '') !== '') {
            $slug = $this->slugify($_POST['slug']);
            if (Page::slugExists($slug, (int) $id)) {
                $slug .= '-' . substr(uniqid(), -4);
            }
        }

        $heroImage = Uploader::handle('hero_image') ?? $page['hero_image'];

        History::save('page', (int) $id, $page, Auth::user()['name']);

        Page::update((int) $id, [
            'slug'             => $slug,
            'title'            => trim($_POST['title'] ?? ''),
            'subtitle'         => trim($_POST['subtitle'] ?? ''),
            'content'          => $this->contentFromForm(),
            'hero_image'       => $heroImage,
            'image_alt'        => trim($_POST['image_alt'] ?? '') ?: null,
            'meta_title'       => trim($_POST['meta_title'] ?? '') ?: null,
            'meta_description' => trim($_POST['meta_description'] ?? '') ?: null,
            'status'           => $this->statusFromForm(),
        ]);

        $this->log('editou a página "' . trim($_POST['title'] ?? '') . '"');
        $this->flash('success', 'Página atualizada com sucesso.');
        $this->redirect('/admin/paginas');
    }

    public function delete(string $id): void
    {
        $this->guardPublished((int) $id);
        $page = Page::find((int) $id);
        Page::delete((int) $id);
        $this->log('excluiu a página "' . ($page['title'] ?? $id) . '"');
        $this->flash('success', 'Página removida.');
        $this->redirect('/admin/paginas');
    }

    public function addAttachments(string $id): void
    {
        $this->guardPublished((int) $id);
        $pageId = (int) $id;
        $files = Uploader::handleMultiplePdf('pdf_files');
        $order = Attachment::countForEntity('page', $pageId);
        $labels = $_POST['pdf_labels'] ?? [];

        foreach ($files as $i => $file) {
            $label = trim($labels[$i] ?? '') ?: null;
            Attachment::create('page', $pageId, $file['path'], $label, $file['size'], $order);
            $order++;
        }

        if (empty($files)) {
            $this->flash('error', 'Nenhum arquivo PDF válido foi enviado.');
        } else {
            $this->flash('success', count($files) . ' arquivo(s) PDF adicionado(s).');
        }

        $page = Page::find($pageId);
        $back = ($page && $page['is_system']) ? '/admin/paginas/sistema/' . $pageId : '/admin/paginas/' . $pageId . '/editar';
        $this->redirect($back);
    }

    public function deleteAttachment(string $id, string $attachmentId): void
    {
        $this->guardPublished((int) $id);
        Attachment::delete((int) $attachmentId);
        $this->flash('success', 'Arquivo removido.');

        $page = Page::find((int) $id);
        $back = ($page && $page['is_system']) ? '/admin/paginas/sistema/' . (int) $id : '/admin/paginas/' . (int) $id . '/editar';
        $this->redirect($back);
    }

    private function slugify(string $text): string
    {
        $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text) ?: $text;
        $text = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $text), '-'));
        return $text ?: 'pagina';
    }
}
