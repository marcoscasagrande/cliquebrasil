<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\SpamGuard;
use App\Models\NewsletterSubscriber;

class NewsletterController extends Controller
{
    public function subscribe(): void
    {
        $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
        $redirectTo = $_POST['redirect_to'] ?? '/';
        // Só caminhos internos: sem isso dava pra mandar o visitante pra outro site
        if (!is_string($redirectTo) || !preg_match('#^/(?!/)[A-Za-z0-9_\-./%]*$#', $redirectTo)) {
            $redirectTo = '/';
        }

        if (SpamGuard::isBot($_POST)) {
            $this->redirect($redirectTo . (strpos($redirectTo, '?') !== false ? '&' : '?') . 'inscrito=1');
            return;
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            NewsletterSubscriber::subscribe($email);
            $this->redirect($redirectTo . (strpos($redirectTo, '?') !== false ? '&' : '?') . 'inscrito=1');
            return;
        }

        $this->redirect($redirectTo . (strpos($redirectTo, '?') !== false ? '&' : '?') . 'inscrito=0');
    }
}
