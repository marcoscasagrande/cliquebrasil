<?php

namespace App\Controllers\Admin;

use App\Core\AdminController;
use App\Core\Uploader;
use App\Core\History;
use App\Core\Permissions;
use App\Models\Post;
use App\Models\Category;
use App\Models\PostImage;
use App\Models\AdminUser;
use App\Models\Attachment;
use App\Models\Tag;
use App\Core\Auth;

class PostAdminController extends AdminController
{
    protected string $section = 'blog';

    public function index(): void
    {
        $page = max(1, (int) ($_GET['pagina'] ?? 1));
        $perPage = 10;
        $busca = trim($_GET['busca'] ?? '');
        $dataInicio = trim($_GET['data_inicio'] ?? '');
        $dataFim = trim($_GET['data_fim'] ?? '');
        $soIa = !empty($_GET['so_ia']);

        $this->view('posts/index', [
            'posts'      => Post::paginate($page, $perPage, $busca, $dataInicio, $dataFim, $soIa),
            'page'       => $page,
            'totalPages' => max(1, (int) ceil(Post::countAll($busca, $dataInicio, $dataFim, $soIa) / $perPage)),
            'busca'      => $busca,
            'dataInicio' => $dataInicio,
            'dataFim'    => $dataFim,
            'soIa'       => $soIa,
        ]);
    }

    /** Redator não mexe no que já está no ar */
    private function guardPublished(int $id): void
    {
        if (Permissions::draftOnly(Auth::user()) && (Post::find($id)['status'] ?? '') === 'published') {
            $this->flash('error', 'Essa postagem já está publicada. Peça a um editor para alterá-la.');
            $this->redirect('/admin/blog');
        }
    }

    private function statusFromForm(): string
    {
        return Permissions::draftOnly(Auth::user()) ? 'draft' : ($_POST['status'] ?? 'draft');
    }

    public function restore(string $id, string $version): void
    {
        $this->guardPublished((int) $id);
        $post = Post::find((int) $id);
        $old = History::all('post', (int) $id)[$version] ?? null;
        if ($post && $old) {
            History::save('post', (int) $id, $post, Auth::user()['name']);
            Post::update((int) $id, array_merge($post, array_intersect_key($old, array_flip(['title', 'excerpt', 'content']))));
            $this->log('restaurou uma versão do post "' . $post['title'] . '"');
            $this->flash('success', 'Versão restaurada.');
        }
        $this->redirect('/admin/blog/' . (int) $id . '/editar');
    }

    public function toggleStatus(string $id): void
    {
        if (Permissions::draftOnly(Auth::user())) {
            $this->flash('error', 'Seu acesso é de redator: a publicação é feita por um editor.');
            $this->redirect('/admin/blog');
        }
        $post = Post::find((int) $id);
        Post::toggleStatus((int) $id);
        $this->log('ativou/desativou o post "' . ($post['title'] ?? $id) . '"');
        $this->flash('success', 'Status do post atualizado.');
        $this->redirect('/admin/blog');
    }

    public function toggleFeatured(string $id): void
    {
        $this->guardPublished((int) $id);
        $post = Post::find((int) $id);
        Post::toggleFeatured((int) $id);
        $this->log('alterou o destaque do post "' . ($post['title'] ?? $id) . '"');
        $this->flash('success', 'Destaque do post atualizado.');
        $this->redirect('/admin/blog');
    }

    public function create(): void
    {
        $this->view('posts/form', [
            'post'          => null,
            'categories'    => Category::all(),
            'authors'       => AdminUser::all(),
            'galleryImages' => [],
        ]);
    }

    public function store(): void
    {
        $slug = $this->slugify($_POST['slug'] ?? $_POST['title'] ?? '');
        if ($slug === '' || Post::slugExists($slug)) {
            $slug .= '-' . substr(uniqid(), -4);
        }

        $image = Uploader::handle('featured_image');

        $newId = Post::create([
            'slug'             => $slug,
            'title'            => trim($_POST['title'] ?? ''),
            'excerpt'          => trim($_POST['excerpt'] ?? ''),
            'content'          => $_POST['content'] ?? '',
            'featured_image'   => $image,
            'image_alt'        => trim($_POST['image_alt'] ?? '') ?: null,
            'meta_title'       => trim($_POST['meta_title'] ?? '') ?: null,
            'meta_description' => trim($_POST['meta_description'] ?? '') ?: null,
            'category_id'      => !empty($_POST['category_id']) ? (int) $_POST['category_id'] : null,
            'author_id'        => !empty($_POST['author_id']) ? (int) $_POST['author_id'] : (Auth::user()['id'] ?? null),
            'youtube_id'       => $this->extractYoutubeId($_POST['youtube_id'] ?? ''),
            'status'           => $this->statusFromForm(),
            'published_at'     => $this->parseScheduledDate($_POST['published_at'] ?? ''),
        ]);

        Tag::syncForPost($newId, $_POST['tags'] ?? '');

        $this->log('criou o post "' . trim($_POST['title'] ?? '') . '"');
        $this->flash('success', 'Post criado com sucesso.');
        $this->redirect('/admin/blog');
    }

    public function edit(string $id): void
    {
        $post = Post::find((int) $id);
        if (!$post) {
            $this->redirect('/admin/blog');
            return;
        }
        $this->view('posts/form', [
            'post'          => $post,
            'categories'    => Category::all(),
            'authors'       => AdminUser::all(),
            'galleryImages' => PostImage::forPost((int) $id),
            'attachments'   => Attachment::forEntity('post', (int) $id),
            'tagsValue'     => Tag::namesForPost((int) $id),
        ]);
    }

    public function update(string $id): void
    {
        $this->guardPublished((int) $id);
        $post = Post::find((int) $id);
        if (!$post) {
            $this->redirect('/admin/blog');
            return;
        }

        // Mantém o endereço já publicado: mudar o título não pode quebrar o link
        $slug = $post['slug'];
        if (trim($_POST['slug'] ?? '') !== '') {
            $slug = $this->slugify($_POST['slug']);
            if (Post::slugExists($slug, (int) $id)) {
                $slug .= '-' . substr(uniqid(), -4);
            }
        }

        $image = Uploader::handle('featured_image') ?? $post['featured_image'];

        History::save('post', (int) $id, $post, Auth::user()['name']);

        Post::update((int) $id, [
            'slug'             => $slug,
            'title'            => trim($_POST['title'] ?? ''),
            'excerpt'          => trim($_POST['excerpt'] ?? ''),
            'content'          => $_POST['content'] ?? '',
            'featured_image'   => $image,
            'image_alt'        => trim($_POST['image_alt'] ?? '') ?: null,
            'meta_title'       => trim($_POST['meta_title'] ?? '') ?: null,
            'meta_description' => trim($_POST['meta_description'] ?? '') ?: null,
            'category_id'      => !empty($_POST['category_id']) ? (int) $_POST['category_id'] : null,
            'author_id'        => !empty($_POST['author_id']) ? (int) $_POST['author_id'] : null,
            'youtube_id'       => $this->extractYoutubeId($_POST['youtube_id'] ?? ''),
            'status'           => $this->statusFromForm(),
            'published_at'     => $this->parseScheduledDate($_POST['published_at'] ?? ''),
        ]);

        Tag::syncForPost((int) $id, $_POST['tags'] ?? '');

        $this->log('editou o post "' . trim($_POST['title'] ?? '') . '"');
        $this->flash('success', 'Post atualizado com sucesso.');
        $this->redirect('/admin/blog');
    }

    /** Pré-visualização do conteúdo antes de salvar — usada pelo botão "Visualizar" */
    public function preview(): void
    {
        $title = trim($_POST['title'] ?? '(sem título)');
        $content = $_POST['content'] ?? '';
        $excerpt = trim($_POST['excerpt'] ?? '');

        require ROOT_PATH . '/app/Views/admin/posts/preview.php';
    }

    public function delete(string $id): void
    {
        $this->guardPublished((int) $id);
        $post = Post::find((int) $id);
        Post::delete((int) $id);
        $this->log('excluiu o post "' . ($post['title'] ?? $id) . '"');
        $this->flash('success', 'Post removido.');
        $this->redirect('/admin/blog');
    }

    public function addGalleryImages(string $id): void
    {
        $this->guardPublished((int) $id);
        $postId = (int) $id;
        $paths = Uploader::handleMultiple('gallery_images');
        $order = PostImage::countForPost($postId);

        foreach ($paths as $path) {
            PostImage::create($postId, $path, null, $order);
            $order++;
        }

        if (empty($paths)) {
            $this->flash('error', 'Nenhuma imagem válida foi enviada.');
        } else {
            $this->flash('success', count($paths) . ' foto(s) adicionada(s) à galeria.');
        }

        $this->redirect('/admin/blog/' . $postId . '/editar');
    }

    public function deleteGalleryImage(string $id, string $imageId): void
    {
        $this->guardPublished((int) $id);
        PostImage::delete((int) $imageId);
        $this->flash('success', 'Foto removida da galeria.');
        $this->redirect('/admin/blog/' . (int) $id . '/editar');
    }

    public function addAttachments(string $id): void
    {
        $this->guardPublished((int) $id);
        $postId = (int) $id;
        $files = Uploader::handleMultiplePdf('pdf_files');
        $order = Attachment::countForEntity('post', $postId);
        $labels = $_POST['pdf_labels'] ?? [];

        foreach ($files as $i => $file) {
            $label = trim($labels[$i] ?? '') ?: null;
            Attachment::create('post', $postId, $file['path'], $label, $file['size'], $order);
            $order++;
        }

        if (empty($files)) {
            $this->flash('error', 'Nenhum arquivo PDF válido foi enviado.');
        } else {
            $this->flash('success', count($files) . ' arquivo(s) PDF adicionado(s).');
        }

        $this->redirect('/admin/blog/' . $postId . '/editar');
    }

    public function deleteAttachment(string $id, string $attachmentId): void
    {
        $this->guardPublished((int) $id);
        Attachment::delete((int) $attachmentId);
        $this->flash('success', 'Arquivo removido.');
        $this->redirect('/admin/blog/' . (int) $id . '/editar');
    }

    /** Converte o valor do campo datetime-local (ex: 2026-08-01T14:30) para o formato do banco */
    private function parseScheduledDate(string $value): ?string
    {
        $value = trim($value);
        if ($value === '') {
            return null;
        }
        $ts = strtotime($value);
        return $ts ? date('Y-m-d H:i:s', $ts) : null;
    }

    /** Aceita o ID puro ou uma URL completa do YouTube colada pelo usuário */
    private function extractYoutubeId(string $value): ?string
    {
        $value = trim($value);
        if ($value === '') {
            return null;
        }

        if (preg_match('#(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/|shorts/))([a-zA-Z0-9_-]{11})#', $value, $m)) {
            return $m[1];
        }

        if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $value)) {
            return $value;
        }

        return null;
    }

    private function slugify(string $text): string
    {
        $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text) ?: $text;
        $text = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $text), '-'));
        return $text ?: 'post';
    }
}
