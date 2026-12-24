<?php

namespace App\Controllers;

use App\Models\Page;
use App\Models\Post;
use App\Models\Category;

/**
 * Gera sitemap.xml e robots.txt dinamicamente — sempre que uma página
 * ou post novo é publicado, eles já entram automaticamente aqui,
 * sem precisar gerar nenhum arquivo manualmente.
 */
class SeoController
{
    public function sitemap(): void
    {
        header('Content-Type: application/xml; charset=UTF-8');

        $urls = [];

        // Páginas fixas do site
        $urls[] = ['loc' => '/', 'priority' => '1.0'];
        $urls[] = ['loc' => '/empresa', 'priority' => '0.8'];
        $urls[] = ['loc' => '/contato', 'priority' => '0.6'];
        $urls[] = ['loc' => '/blog', 'priority' => '0.7'];

        // Páginas criadas pelo admin (publicadas)
        foreach (Page::customPages(true) as $page) {
            $urls[] = [
                'loc'     => '/pagina/' . $page['slug'],
                'lastmod' => substr($page['updated_at'] ?? $page['created_at'], 0, 10),
                'priority' => '0.7',
            ];
        }

        // Posts do blog (publicados)
        foreach (Post::published() as $post) {
            $urls[] = [
                'loc'     => '/blog/' . $post['slug'],
                'lastmod' => substr($post['updated_at'] ?? $post['created_at'], 0, 10),
                'priority' => '0.6',
            ];
        }

        // Categorias do blog
        foreach (Category::all() as $cat) {
            $urls[] = ['loc' => '/blog/categoria/' . $cat['slug'], 'priority' => '0.5'];
        }

        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $url) {
            echo "  <url>\n";
            echo '    <loc>' . htmlspecialchars(BASE_URL . $url['loc']) . "</loc>\n";
            if (!empty($url['lastmod'])) {
                echo '    <lastmod>' . htmlspecialchars($url['lastmod']) . "</lastmod>\n";
            }
            echo '    <priority>' . $url['priority'] . "</priority>\n";
            echo "  </url>\n";
        }

        echo '</urlset>';
    }

    public function robots(): void
    {
        header('Content-Type: text/plain; charset=UTF-8');

        echo "User-agent: *\n";
        echo "Allow: /\n";
        echo "Disallow: /admin\n";
        echo "Sitemap: " . BASE_URL . "/sitemap.xml\n";
    }
}
