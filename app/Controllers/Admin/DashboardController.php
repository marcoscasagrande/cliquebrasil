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
            'totalPosts'      => count(Post::all()),
            'totalPages'      => count(Page::customPages()),
            'totalFeatured'   => count(FeaturedItem::all()),
            'unreadMessages'  => ContactMessage::countUnread(),
            'newsletterCount' => NewsletterSubscriber::count(),
        ]);
    }
}
