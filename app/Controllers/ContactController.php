<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Mailer;
use App\Core\SpamGuard;
use App\Models\Page;
use App\Models\ContactMessage;
use App\Models\Setting;
use App\Models\Attachment;

class ContactController extends Controller
{
    public function show(): void
    {
        $page = Page::findBySlug('contato');
        $this->view('contato', [
            'page'        => $page,
            'success'     => isset($_GET['enviado']),
            'attachments' => $page ? Attachment::forEntity('page', (int) $page['id']) : [],
        ]);
    }

    public function send(): void
    {
        // Envio suspeito de robô: finge sucesso, mas não salva nem envia nada
        if (SpamGuard::isBot($_POST)) {
            $this->redirect('/contato?enviado=1');
            return;
        }

        $name    = trim($_POST['name'] ?? '');
        $email   = trim($_POST['email'] ?? '');
        $phone   = trim($_POST['phone'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if ($name === '' || $email === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $page = Page::findBySlug('contato');
            $this->view('contato', [
                'page'        => $page,
                'error'       => 'Preencha nome, e-mail válido e mensagem.',
                'old'         => compact('name', 'email', 'phone', 'message'),
                'attachments' => $page ? Attachment::forEntity('page', (int) $page['id']) : [],
            ]);
            return;
        }

        ContactMessage::create(compact('name', 'email', 'phone', 'message'));

        $settings = Setting::get();
        $to = $settings['contact_email_to'] ?? null;
        if ($to) {
            $siteName = $settings['site_name'] ?? 'Clique Brasil';
            $body = "Nova mensagem pelo site {$siteName}\n\n"
                  . "Nome: {$name}\nE-mail: {$email}\nTelefone: {$phone}\n\nMensagem:\n{$message}";
            Mailer::send($to, 'Nova mensagem de contato - ' . $siteName, $body, $email);
        }

        $this->redirect('/contato?enviado=1');
    }

    /** Formulário "Fale com o chef" da página de Franquia */
    public function sendFranchise(): void
    {
        if (SpamGuard::isBot($_POST)) {
            $this->redirect('/pagina/franquia?enviado=1');
            return;
        }

        $name    = trim($_POST['name'] ?? '');
        $email   = trim($_POST['email'] ?? '');
        $phone   = trim($_POST['phone'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if ($name === '' || $email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->redirect('/pagina/franquia?enviado=0');
            return;
        }

        ContactMessage::create([
            'name' => $name, 'email' => $email, 'phone' => $phone,
            'message' => $message !== '' ? $message : 'Interesse em franquia (sem mensagem adicional).',
            'source' => 'franquia',
        ]);

        $settings = Setting::get();
        $to = $settings['contact_email_to'] ?? null;
        if ($to) {
            $siteName = $settings['site_name'] ?? 'Clique Brasil';
            $body = "Novo interesse em franquia - {$siteName}\n\n"
                  . "Nome: {$name}\nE-mail: {$email}\nTelefone: {$phone}\n\nMensagem:\n{$message}";
            Mailer::send($to, 'Novo interesse em franquia - ' . $siteName, $body, $email);
        }

        $this->redirect('/pagina/franquia?enviado=1');
    }
}
