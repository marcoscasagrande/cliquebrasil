<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Post;
use App\Models\Setting;
use App\Models\Category;
use App\Models\PostImage;
use App\Models\AdminUser;
use App\Models\PageView;
use App\Models\Attachment;
use App\Models\Tag;

class BlogController extends Controller
{
    public function feed(): void
    {
        header('Content-Type: application/rss+xml; charset=UTF-8');

        $settings = Setting::get();
        $posts = Post::published(20);
        $siteName = $settings['site_name'] ?? "Big Hau's Bistrô";
        $tagline = $settings['tagline'] ?? '';

        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">' . "\n";
        echo "<channel>\n";
        echo '  <title>' . htmlspecialchars('Blog ' . $siteName) . "</title>\n";
        echo '  <link>' . htmlspecialchars(BASE_URL . '/blog') . "</link>\n";
        echo '  <description>' . htmlspecialchars($tagline) . "</description>\n";
        echo '  <language>pt-BR</language>' . "\n";
        echo '  <atom:link href="' . htmlspecialchars(BASE_URL . '/blog/feed.xml') . '" rel="self" type="application/rss+xml" />' . "\n";

        foreach ($posts as $post) {
            $link = BASE_URL . '/blog/' . $post['slug'];
            $pubDate = date(DATE_RSS, strtotime($post['published_at'] ?? $post['created_at']));
            echo "  <item>\n";
            echo '    <title>' . htmlspecialchars($post['title']) . "</title>\n";
            echo '    <link>' . htmlspecialchars($link) . "</link>\n";
            echo '    <guid isPermaLink="true">' . htmlspecialchars($link) . "</guid>\n";
            echo '    <pubDate>' . $pubDate . "</pubDate>\n";
            echo '    <description>' . htmlspecialchars($post['excerpt'] ?? '') . "</description>\n";
            echo "  </item>\n";
        }

        echo "</channel>\n</rss>";
    }

    public function index(): void
    {
        $page = max(1, (int) ($_GET['pagina'] ?? 1));
        $perPage = 6;
        $offset = ($page - 1) * $perPage;

        $posts = Post::published($perPage, $offset);
        $total = Post::countPublished();
        $totalPages = (int) ceil($total / $perPage);

        $this->view('blog/index', [
            'posts'      => $posts,
            'page'       => $page,
            'totalPages' => $totalPages,
            'categories' => Category::mostActive(),
            'activeCategory' => null,
        ]);
    }

    public function category(string $slug): void
    {
        $category = Category::findBySlug($slug);
        if (!$category) {
            http_response_code(404);
            $this->view('404');
            return;
        }

        $page = max(1, (int) ($_GET['pagina'] ?? 1));
        $perPage = 6;
        $offset = ($page - 1) * $perPage;

        $posts = Post::publishedByCategory((int) $category['id'], $perPage, $offset);
        $total = Post::countPublishedByCategory((int) $category['id']);
        $totalPages = max(1, (int) ceil($total / $perPage));

        $this->view('blog/index', [
            'posts'          => $posts,
            'page'           => $page,
            'totalPages'     => $totalPages,
            'categories'     => Category::mostActive(),
            'activeCategory' => $category,
        ]);
    }

    public function tag(string $slug): void
    {
        $tag = Tag::findBySlug($slug);
        if (!$tag) {
            http_response_code(404);
            $this->view('404');
            return;
        }

        $page = max(1, (int) ($_GET['pagina'] ?? 1));
        $perPage = 6;
        $offset = ($page - 1) * $perPage;

        $posts = Post::publishedByTag((int) $tag['id'], $perPage, $offset);
        $total = Tag::postCount((int) $tag['id']);
        $totalPages = max(1, (int) ceil($total / $perPage));

        $this->view('blog/index', [
            'posts'          => $posts,
            'page'           => $page,
            'totalPages'     => $totalPages,
            'categories'     => Category::mostActive(),
            'activeCategory' => null,
            'activeTag'      => $tag,
        ]);
    }

    public function show(string $slug): void
    {
        $post = Post::findBySlug($slug);

        if (!$post) {
            http_response_code(404);
            $this->view('404');
            return;
        }

        $category = $post['category_id'] ? Category::find((int) $post['category_id']) : null;
        $author = $post['author_id'] ? AdminUser::find((int) $post['author_id']) : null;
        $galleryImages = PostImage::forPost((int) $post['id']);
        $postTags = Tag::forPost((int) $post['id']);
        $attachments = Attachment::forEntity('post', (int) $post['id']);
        $relatedPosts = Post::related((int) $post['id'], $post['category_id'] ? (int) $post['category_id'] : null, 3);
        $viewCount = PageView::countForPath('/blog/' . $post['slug']);

        $this->view('blog/show', [
            'post'          => $post,
            'category'      => $category,
            'author'        => $author,
            'galleryImages' => $galleryImages,
            'postTags'      => $postTags,
            'attachments'   => $attachments,
            'relatedPosts'  => $relatedPosts,
            'viewCount'     => $viewCount,
        ]);
    }
}
