<?php

namespace App\Controllers\Admin;

use App\Core\AdminController;
use App\Models\Post;
use App\Models\Page;
use App\Models\FeaturedItem;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;

class DashboardController extends AdminController
{
    public function index(): void
    {
        $this->view('dashboard', [
            'totalPosts'      => Post::countAll(),
            'visits'          => $this->visitsByDay(),
            'topPosts'        => Post::mostRead(7, 5),
            'drafts'          => \App\Core\Database::pdo()->query("SELECT id, title FROM posts WHERE status = 'draft' ORDER BY created_at DESC LIMIT 6")->fetchAll(),
            'totalPages'      => count(Page::customPages()),
            'totalFeatured'   => count(FeaturedItem::all()),
            'unreadMessages'  => ContactMessage::countUnread(),
            'newsletterCount' => NewsletterSubscriber::count(),
        ]);
    }

    /** Visualizações dos últimos 14 dias, incluindo os dias sem visita */
    private function visitsByDay(): array
    {
        $days = [];
        for ($i = 13; $i >= 0; $i--) {
            $days[date('Y-m-d', strtotime("-{$i} days"))] = 0;
        }
        $stmt = \App\Core\Database::pdo()->prepare('SELECT DATE(created_at) AS day, COUNT(*) AS total FROM page_views WHERE created_at >= ? GROUP BY DATE(created_at)');
        $stmt->execute([array_key_first($days) . ' 00:00:00']);
        foreach ($stmt->fetchAll() as $row) {
            if (isset($days[$row['day']])) {
                $days[$row['day']] = (int) $row['total'];
            }
        }
        return $days;
    }
}
