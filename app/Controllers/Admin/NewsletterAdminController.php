<?php

namespace App\Controllers\Admin;

use App\Core\AdminController;
use App\Models\NewsletterSubscriber;

class NewsletterAdminController extends AdminController
{
    protected string $section = 'newsletter';

    public function index(): void
    {
        $this->view('newsletter/index', ['subscribers' => NewsletterSubscriber::all()]);
    }

    public function export(): void
    {
        $subscribers = NewsletterSubscriber::all();

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="newsletter-cliquebrasil-' . date('Y-m-d') . '.csv"');

        // BOM para o Excel abrir acentuação certinha
        echo "\xEF\xBB\xBF";

        $out = fopen('php://output', 'w');
        fputcsv($out, ['E-mail', 'Inscrito em']);
        foreach ($subscribers as $s) {
            fputcsv($out, [$s['email'], date('d/m/Y H:i', strtotime($s['created_at']))]);
        }
        fclose($out);
        exit;
    }

    public function delete(string $id): void
    {
        NewsletterSubscriber::delete((int) $id);
        $this->flash('success', 'Assinante removido.');
        $this->redirect('/admin/newsletter');
    }
}
