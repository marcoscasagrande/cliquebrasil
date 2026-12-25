<?php

namespace App\Core;

/**
 * Controller base das telas do admin.
 * Usa um layout próprio (admin/layout.php) diferente do site público.
 */
class AdminController
{
    /** Chave da seção do menu (ver Permissions::SECTIONS) — controla o acesso.
     *  Deixe em branco para telas sempre acessíveis a qualquer usuário logado (ex: Painel). */
    protected string $section = '';

    /** Só true em telas exclusivas do usuário "master" (ex: Usuários) — não pode
     *  ser liberado nem pra "admin" nem por permissão customizada. */
    protected bool $requiresMaster = false;

    /** Só a tela de Licença funciona sem uma licença válida */
    protected bool $requiresLicense = true;

    public function __construct()
    {
        Auth::requireAuth();
        $user = Auth::user();

        if ($this->requiresLicense && !License::valid()) {
            header('Location: ' . BASE_URL . '/admin/licenca');
            exit;
        }

        if ($this->requiresMaster && !Auth::isMaster()) {
            http_response_code(403);
            die('Esta área é restrita ao administrador master.');
        }

        if ($this->section !== '' && !Permissions::can($user, $this->section)) {
            http_response_code(403);
            die('Você não tem acesso a esta área. Fale com o administrador do site se precisar.');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Quando o arquivo enviado é maior que o limite do PHP (post_max_size),
            // o PHP descarta TODO o $_POST silenciosamente — inclusive o token CSRF.
            // Detectamos esse caso aqui para dar uma mensagem clara, em vez do erro
            // genérico de sessão/formulário expirado.
            $contentLength = (int) ($_SERVER['CONTENT_LENGTH'] ?? 0);
            if (empty($_POST) && empty($_FILES) && $contentLength > 0) {
                http_response_code(413);
                die('O arquivo enviado é muito grande para o limite atual do servidor. Tente uma imagem menor, ou peça para aumentar o limite de upload (post_max_size) na hospedagem.');
            }

            if (!Csrf::verify()) {
                http_response_code(419);
                die('Sua sessão expirou ou o formulário está desatualizado. Volte à página anterior, recarregue e tente novamente.');
            }

            // Limpa no fim da requisição, depois que a alteração já foi gravada
            register_shutdown_function([\App\Controllers\HomeController::class, 'limparCache']);
        }
    }

    protected function view(string $view, array $data = []): void
    {
        $data['admin'] = Auth::user();
        extract($data);
        $viewFile = ROOT_PATH . '/app/Views/admin/' . $view . '.php';

        if (!file_exists($viewFile)) {
            die("View de admin não encontrada: {$view}");
        }

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        require ROOT_PATH . '/app/Views/admin/layout.php';
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . BASE_URL . $path);
        exit;
    }

    protected function flash(string $type, string $message): void
    {
        Auth::start();
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    /** Registra uma ação no log do admin (ex: $this->log('excluiu o post "Título"')) */
    protected function log(string $action): void
    {
        $user = Auth::user();
        \App\Models\ActionLog::record($user['id'] ?? null, $user['name'] ?? 'Desconhecido', $action);
    }
}
