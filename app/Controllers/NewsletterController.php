<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\SpamGuard;
use App\Models\NewsletterSubscriber;

class NewsletterController extends Controller
{
    public function subscribe(): void
    {
        $email = trim($_POST['email'] ?? '');
        $redirectTo = $_POST['redirect_to'] ?? '/';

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
