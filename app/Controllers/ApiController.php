<?php

namespace App\Controllers;

use App\Models\Post;
use App\Models\Category;
use App\Models\Setting;
use App\Core\Analytics;

/**
 * API em JSON pro app Android (e qualquer outro cliente externo) consumir.
 * Sempre GET, sempre público (conteúdo já publicado), sem autenticação —
 * é só uma versão em JSON do que já é público no site.
 */
class ApiController
{
    private function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *'); // libera pro app acessar de qualquer origem
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    private function absoluteUrl(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }
        if (strpos($path, 'http://') === 0 || strpos($path, 'https://') === 0) {
            return $path;
        }
        return BASE_URL . '/' . ltrim($path, '/');
    }

    private function formatPost(array $post, ?array $categoriesById = null): array
    {
        $category = null;
        if (!empty($post['category_id']) && $categoriesById !== null && isset($categoriesById[$post['category_id']])) {
            $cat = $categoriesById[$post['category_id']];
            $category = ['id' => (int) $cat['id'], 'name' => $cat['name'], 'slug' => $cat['slug']];
        }

        return [
            'id'             => (int) $post['id'],
            'slug'           => $post['slug'],
            'title'          => $post['title'],
            'excerpt'        => $post['excerpt'] ?? null,
            'featured_image' => $this->absoluteUrl($post['featured_image'] ?? null),
            'image_alt'      => $post['image_alt'] ?? null,
            'category'       => $category,
            'is_featured'    => (bool) ($post['is_featured'] ?? false),
            'published_at'   => $post['published_at'] ?? $post['created_at'] ?? null,
        ];
    }

    private function categoriesById(): array
    {
        $byId = [];
        foreach (Category::all() as $c) {
            $byId[$c['id']] = $c;
        }
        return $byId;
    }

    /** GET /api/posts?pagina=1&categoria=slug&busca=termo */
    public function posts(): void
    {
        $page = max(1, (int) ($_GET['pagina'] ?? 1));
        $perPage = 15;
        $offset = ($page - 1) * $perPage;
        $categorySlug = trim($_GET['categoria'] ?? '');
        $search = trim($_GET['busca'] ?? '');
        $catsById = $this->categoriesById();

        if ($search !== '') {
            $posts = Post::search($search, $perPage, $offset);
            $total = Post::countSearch($search);
        } elseif ($categorySlug !== '') {
            $category = Category::findBySlug($categorySlug);
            if (!$category) {
                $this->json(['error' => 'Categoria não encontrada'], 404);
                return;
            }
            $posts = Post::publishedByCategory((int) $category['id'], $perPage, $offset);
            $total = Post::countPublishedByCategory((int) $category['id']);
        } else {
            $posts = Post::published($perPage, $offset);
            $total = Post::countPublished();
        }

        $this->json([
            'page'        => $page,
            'per_page'    => $perPage,
            'total'       => $total,
            'total_pages' => (int) ceil($total / $perPage),
            'posts'       => array_map(fn($p) => $this->formatPost($p, $catsById), $posts),
        ]);
    }

    /** GET /api/posts/{slug} */
    public function postShow(string $slug): void
    {
        $post = Post::findBySlug($slug);
        if (!$post || $post['status'] !== 'published') {
            $this->json(['error' => 'Matéria não encontrada'], 404);
            return;
        }

        Analytics::track('/blog/' . $slug);

        $catsById = $this->categoriesById();
        $data = $this->formatPost($post, $catsById);
        $data['content'] = $post['content'] ?? '';

        $related = Post::related((int) $post['id'], $post['category_id'] ? (int) $post['category_id'] : null, 5);
        $data['related'] = array_map(fn($p) => $this->formatPost($p, $catsById), $related);

        $this->json($data);
    }

    /** GET /api/categories */
    public function categories(): void
    {
        $this->json([
            'categories' => array_map(function ($c) {
                return ['id' => (int) $c['id'], 'name' => $c['name'], 'slug' => $c['slug']];
            }, Category::mostActive()),
        ]);
    }

    /** GET /api/destaques — posts mais lidos, pra tela inicial do app */
    public function highlights(): void
    {
        $catsById = $this->categoriesById();
        $mostRead = Post::mostRead(7, 8);
        $this->json([
            'highlights' => array_map(fn($p) => $this->formatPost($p, $catsById), $mostRead),
        ]);
    }

    /** GET /api/config — dados do site pro app se "vestir" com a identidade certa */
    public function config(): void
    {
        $settings = Setting::get();
        $this->json([
            'site_name' => $settings['site_name'] ?? '',
            'tagline'   => $settings['tagline'] ?? '',
            'logo'      => $this->absoluteUrl($settings['logo_path'] ?? null),
            'favicon'   => $this->absoluteUrl($settings['favicon_path'] ?? $settings['logo_path'] ?? null),
            'colors'    => [
                'dark'      => $settings['color_dark'] ?? '#2B0805',
                'primary'   => $settings['color_primary'] ?? '#B98D42',
                'secondary' => $settings['color_secondary'] ?? '#E3C685',
                'light'     => $settings['color_light'] ?? '#F2EEE3',
            ],
        ]);
    }
}
