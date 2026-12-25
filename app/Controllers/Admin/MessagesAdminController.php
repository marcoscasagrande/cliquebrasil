<?php

namespace App\Controllers\Admin;

use App\Core\AdminController;
use App\Core\Mailer;
use App\Models\ContactMessage;

class MessagesAdminController extends AdminController
{
    protected string $section = 'mensagens';

    public function index(): void
    {
        $this->view('messages/index', ['messages' => ContactMessage::all()]);
    }

    public function read(string $id): void
    {
        ContactMessage::markRead((int) $id);
        $this->redirect('/admin/mensagens');
    }

    public function reply(string $id): void
    {
        $message = ContactMessage::find((int) $id);
        $replyText = trim($_POST['reply_text'] ?? '');

        if ($message && $replyText !== '') {
            $body = "Olá, {$message['name']}!\n\n{$replyText}\n\n---\nMensagem original enviada por você:\n{$message['message']}";
            Mailer::send($message['email'], 'Resposta de ' . (\App\Models\Setting::get()['site_name'] ?? 'Clique Brasil'), $body);
            ContactMessage::reply((int) $id, $replyText);
            $this->flash('success', 'Resposta enviada para ' . $message['email'] . '.');
        }

        $this->redirect('/admin/mensagens');
    }

    public function delete(string $id): void
    {
        ContactMessage::delete((int) $id);
        $this->flash('success', 'Mensagem removida.');
        $this->redirect('/admin/mensagens');
    }
}
