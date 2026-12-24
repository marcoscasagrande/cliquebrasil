<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Post;

class SearchController extends Controller
{
    public function index(): void
    {
        $query = trim($_GET['q'] ?? '');
        $page = max(1, (int) ($_GET['pagina'] ?? 1));
        $perPage = 8;
        $offset = ($page - 1) * $perPage;

        $posts = [];
        $total = 0;

        if ($query !== '') {
            $posts = Post::search($query, $perPage, $offset);
            $total = Post::countSearch($query);
        }

        $totalPages = max(1, (int) ceil($total / $perPage));

        $this->view('search', [
            'query'      => $query,
            'posts'      => $posts,
            'total'      => $total,
            'page'       => $page,
            'totalPages' => $totalPages,
        ]);
    }
}
