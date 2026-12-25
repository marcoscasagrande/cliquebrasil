<?php

namespace App\Controllers\Admin;

use App\Core\AdminController;
use App\Core\AutoNewsService;
use App\Models\Setting;
use App\Models\AutoNewsLog;
use App\Models\AutoNewsSource;
use App\Models\Category;
use App\Models\AdminUser;

class AutoNewsAdminController extends AdminController
{
    protected string $section = 'auto_news';

    public function index(): void
    {
        $settings = Setting::get();

        // Garante que sempre existe um token de cron, não importa se o
        // site foi instalado com o schema.sql novo ou com uma migração.
        if (empty($settings['auto_news_cron_token'])) {
            $novoToken = bin2hex(random_bytes(16));
            Setting::updateAutoNews(['auto_news_cron_token' => $novoToken]);
            $settings['auto_news_cron_token'] = $novoToken;
        }

        $testResults = $_SESSION['auto_news_test_results'] ?? null;
        $testAt = $_SESSION['auto_news_test_at'] ?? null;
        unset($_SESSION['auto_news_test_results'], $_SESSION['auto_news_test_at']);

        $this->view('auto-news/index', [
            'settings'    => $settings,
            'fontes'      => AutoNewsSource::all(),
            'logs'        => AutoNewsLog::recent(20),
            'categories'  => Category::all(),
            'authors'     => AdminUser::all(),
            'testResults' => $testResults,
            'testAt'      => $testAt,
            'cronUrl'     => BASE_URL . '/cron/noticias-automaticas?token=' . urlencode((string) ($settings['auto_news_cron_token'] ?? '')),
        ]);
    }

    public function updateSettings(): void
    {
        $current = Setting::get();

        $data = [
            'auto_news_enabled'             => !empty($_POST['auto_news_enabled']) ? 1 : 0,
            'auto_news_gemini_key'          => trim($_POST['auto_news_gemini_key'] ?? ($current['auto_news_gemini_key'] ?? '')),
            'auto_news_gemini_model'        => trim($_POST['auto_news_gemini_model'] ?? 'gemini-3.1-flash-lite') ?: 'gemini-3.1-flash-lite',
            'auto_news_default_category_id' => !empty($_POST['auto_news_default_category_id']) ? (int) $_POST['auto_news_default_category_id'] : null,
            'auto_news_default_author_id'   => !empty($_POST['auto_news_default_author_id']) ? (int) $_POST['auto_news_default_author_id'] : null,
            'auto_news_alert_email'         => trim($_POST['auto_news_alert_email'] ?? ''),
        ];

        Setting::updateAutoNews($data);

        $this->log('atualizou as configurações do robô de notícias automáticas');
        $this->flash('success', 'Configurações salvas.');
        $this->redirect('/admin/noticias-automaticas');
    }

    /** Botão "Rodar agora" no admin (roda na hora, com o usuário logado esperando) */
    public function runNow(): void
    {
        $settings = Setting::get();
        $service = new AutoNewsService($settings);
        $resumo = $service->run();

        $this->log('rodou o robô de notícias automáticas manualmente (' . $resumo['novas_noticias'] . ' nova(s))');

        if ($resumo['status'] === 'erro') {
            $this->flash('error', 'Não rodou: ' . ($resumo['mensagem'] ?? 'erro desconhecido.'));
        } else {
            $this->flash('success', ($resumo['novas_noticias'] ?? 0) . ' matéria(s) nova(s) publicada(s). ' . ($resumo['mensagem'] ?? ''));
        }

        $this->redirect('/admin/noticias-automaticas');
    }

    /** Gera um novo token secreto do cron (caso o antigo vaze / precise trocar) */
    public function regenerateToken(): void
    {
        $novoToken = bin2hex(random_bytes(16));
        Setting::updateAutoNews(['auto_news_cron_token' => $novoToken]);
        $this->log('gerou um novo token de cron pro robô de notícias');
        $this->flash('success', 'Novo link de cron gerado. Atualize o agendamento no seu painel de hospedagem.');
        $this->redirect('/admin/noticias-automaticas');
    }

    // ---------------- CRUD de fontes RSS ----------------

    public function storeSource(): void
    {
        $name = trim($_POST['name'] ?? '');
        $rssUrl = trim($_POST['rss_url'] ?? '');

        if ($name === '' || $rssUrl === '' || !filter_var($rssUrl, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $rssUrl)) {
            $this->flash('error', 'Preencha o nome e um link de RSS válido.');
            $this->redirect('/admin/noticias-automaticas');
            return;
        }

        AutoNewsSource::create([
            'name'          => $name,
            'rss_url'       => $rssUrl,
            'category_name' => trim($_POST['category_name'] ?? ''),
            'sort_order'    => AutoNewsSource::count(),
        ]);

        $this->log('adicionou a fonte RSS "' . $name . '"');
        $this->flash('success', 'Fonte adicionada.');
        $this->redirect('/admin/noticias-automaticas');
    }

    public function updateSource(string $id): void
    {
        $name = trim($_POST['name'] ?? '');
        $rssUrl = trim($_POST['rss_url'] ?? '');

        if ($name === '' || $rssUrl === '' || !filter_var($rssUrl, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $rssUrl)) {
            $this->flash('error', 'Preencha o nome e um link de RSS válido.');
            $this->redirect('/admin/noticias-automaticas');
            return;
        }

        AutoNewsSource::update((int) $id, [
            'name'          => $name,
            'rss_url'       => $rssUrl,
            'category_name' => trim($_POST['category_name'] ?? ''),
            'sort_order'    => (int) ($_POST['sort_order'] ?? 0),
        ]);

        $this->log('editou a fonte RSS "' . $name . '"');
        $this->flash('success', 'Fonte atualizada.');
        $this->redirect('/admin/noticias-automaticas');
    }

    public function toggleSource(string $id): void
    {
        AutoNewsSource::toggleActive((int) $id);
        $this->flash('success', 'Status da fonte atualizado.');
        $this->redirect('/admin/noticias-automaticas');
    }

    public function deleteSource(string $id): void
    {
        $fonte = AutoNewsSource::find((int) $id);
        AutoNewsSource::delete((int) $id);
        $this->log('removeu a fonte RSS "' . ($fonte['name'] ?? $id) . '"');
        $this->flash('success', 'Fonte removida.');
        $this->redirect('/admin/noticias-automaticas');
    }

    /** Botão "Testar fontes" — checa cada RSS de verdade, sem publicar nada */
    public function testSources(): void
    {
        $settings = Setting::get();
        $service = new AutoNewsService($settings);
        $fontes = AutoNewsSource::all();

        $resultados = $service->testarFontes($fontes);

        $funcionando = count(array_filter($resultados, fn($r) => $r['ok']));
        $comProblema = count($resultados) - $funcionando;

        // Guarda o resultado na sessão só pra essa próxima tela (não precisa
        // de tabela no banco pra isso — é só pra você ver na hora).
        $_SESSION['auto_news_test_results'] = $resultados;
        $_SESSION['auto_news_test_at'] = date('d/m/Y H:i');

        $this->log('testou as fontes RSS (' . $funcionando . ' ok, ' . $comProblema . ' com problema)');
        $this->flash('success', "Teste concluído: {$funcionando} fonte(s) OK, {$comProblema} com problema.");
        $this->redirect('/admin/noticias-automaticas');
    }
}
