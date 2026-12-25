<?php

namespace App\Controllers;

use App\Core\AutoNewsService;
use App\Core\SiteDiagnosticsService;
use App\Models\Setting;

/**
 * Endpoint público (sem login) pra ser chamado pelo cron da hospedagem
 * a cada 2 horas. Protegido por um token secreto gerado em Configurações
 * → Notícias Automáticas, então só quem tem o link consegue disparar.
 */
class CronController
{
    public function autoNoticias(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $settings = Setting::get();
        $tokenEsperado = (string) ($settings['auto_news_cron_token'] ?? '');
        $tokenRecebido = (string) ($_GET['token'] ?? '');

        if ($tokenEsperado === '' || !hash_equals($tokenEsperado, $tokenRecebido)) {
            http_response_code(403);
            echo json_encode(['error' => 'Token inválido ou ausente.']);
            return;
        }

        if (!\App\Core\License::valid()) {
            http_response_code(403);
            echo json_encode(['error' => 'Licença inválida para este domínio.']);
            return;
        }

        $service = new AutoNewsService($settings);
        $resumo = $service->run();

        echo json_encode($resumo, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }

    public function diagnostico(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        $settings = Setting::get();
        $tokenEsperado = (string) ($settings['diagnostics_cron_token'] ?? '');
        $tokenRecebido = (string) ($_GET['token'] ?? '');

        if ($tokenEsperado === '' || !hash_equals($tokenEsperado, $tokenRecebido)) {
            http_response_code(403);
            echo json_encode(['error' => 'Token inválido ou ausente.']);
            return;
        }

        $service = new SiteDiagnosticsService();
        $resultado = $service->run();
        echo json_encode($resultado, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}
