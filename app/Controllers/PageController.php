<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Page;
use App\Models\Attachment;

class PageController extends Controller
{
    /** Página fixa "empresa" */
    public function empresa(): void
    {
        $page = Page::findBySlug('empresa');
        if (!$page) {
            http_response_code(404);
            $this->view('404');
            return;
        }
        $this->view('empresa', [
            'page'        => $page,
            'attachments' => Attachment::forEntity('page', (int) $page['id']),
        ]);
    }

    /** Páginas criadas livremente pelo admin: /pagina/{slug} */
    public function show(string $slug): void
    {
        $page = Page::findBySlug($slug);

        if (!$page || $page['is_system'] == 1 || $page['status'] !== 'published') {
            http_response_code(404);
            $this->view('404');
            return;
        }

        $this->view('page', [
            'page'        => $page,
            'attachments' => Attachment::forEntity('page', (int) $page['id']),
        ]);
    }
}
