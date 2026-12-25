<?php

namespace App\Models;

use App\Core\Database;

/** Configurações gerais do site (linha única na tabela settings) */
class Setting
{
    public static function get(): array
    {
        $stmt = Database::pdo()->query('SELECT * FROM settings WHERE id = 1 LIMIT 1');
        $row = $stmt->fetch();
        return $row ?: [];
    }

    public static function update(array $data): void
    {
        $stmt = Database::pdo()->prepare(
            'UPDATE settings SET
                site_name = ?, tagline = ?, logo_path = ?, favicon_path = ?, phone = ?, whatsapp = ?, address = ?,
                home_layout = ?, show_categories_in_menu = ?,
                instagram_url = ?, facebook_url = ?, cardapio_url = ?, contact_email_to = ?, header_display = ?,
                fb_pixel_id = ?, ga_id = ?, adsense_client_id = ?, adsense_in_article_code = ?,
                google_site_verification = ?, bing_site_verification = ?, custom_head_code = ?,
                color_dark = ?, color_primary = ?, color_secondary = ?, color_light = ?,
                font_display = ?, font_body = ?,
                smtp_host = ?, smtp_port = ?, smtp_user = ?, smtp_pass = ?, smtp_secure = ?
             WHERE id = 1'
        );
        $stmt->execute([
            $data['site_name'], $data['tagline'] ?? null, $data['logo_path'] ?? null, $data['favicon_path'] ?? null,
            $data['phone'] ?? null, $data['whatsapp'] ?? null, $data['address'] ?? null,
            $data['home_layout'] ?? 'classico', $data['show_categories_in_menu'] ?? 0,
            $data['instagram_url'] ?? null, $data['facebook_url'] ?? null, $data['cardapio_url'] ?? null,
            $data['contact_email_to'] ?? null, $data['header_display'] ?? 'both', $data['fb_pixel_id'] ?? null, $data['ga_id'] ?? null,
            $data['adsense_client_id'] ?? null, $data['adsense_in_article_code'] ?? null,
            $data['google_site_verification'] ?? null, $data['bing_site_verification'] ?? null,
            $data['custom_head_code'] ?? null,
            $data['color_dark'] ?? null, $data['color_primary'] ?? null,
            $data['color_secondary'] ?? null, $data['color_light'] ?? null,
            $data['font_display'] ?? null, $data['font_body'] ?? null,
            $data['smtp_host'] ?? null, $data['smtp_port'] ?? null,
            $data['smtp_user'] ?? null, $data['smtp_pass'] ?? null, $data['smtp_secure'] ?? null,
        ]);

        if (!empty($data['color_menu'])) {
            self::saveMenuColor($data['color_menu']);
        }
    }

    /** Ativa um modelo de site e, se pedido, as cores e fontes dele. */
    public static function applyTheme(string $slug, array $estilo): void
    {
        $pdo = Database::pdo();
        $colunas = self::get();
        if (!array_key_exists('theme', $colunas)) {
            $pdo->exec('ALTER TABLE settings ADD COLUMN theme VARCHAR(40) NULL');
        }
        $pdo->prepare('UPDATE settings SET theme = ? WHERE id = 1')->execute([$slug]);

        if (!empty($estilo['color_menu'])) {
            self::saveMenuColor($estilo['color_menu']);
        }
        $permitidas = ['color_dark', 'color_primary', 'color_secondary', 'color_light', 'font_display', 'font_body'];
        foreach (array_intersect_key($estilo, array_flip($permitidas)) as $coluna => $valor) {
            $pdo->prepare("UPDATE settings SET {$coluna} = ? WHERE id = 1")->execute([$valor]);
        }
    }

    /** Grava a cor do menu, criando a coluna na primeira vez (bancos antigos não a têm). */
    private static function saveMenuColor(string $color): void
    {
        $pdo = Database::pdo();
        if (!array_key_exists('color_menu', self::get())) {
            $pdo->exec('ALTER TABLE settings ADD COLUMN color_menu VARCHAR(7) NULL');
        }
        $pdo->prepare('UPDATE settings SET color_menu = ? WHERE id = 1')->execute([$color]);
    }

    /**
     * Atualiza só os campos do robô de notícias automáticas, sem exigir
     * o resto do formulário de Configurações (tela própria, formulário
     * separado).
     */
    public static function updateAutoNews(array $data): void
    {
        if (empty($data)) {
            return;
        }
        $colunasPermitidas = [
            'auto_news_enabled', 'auto_news_gemini_key', 'auto_news_gemini_model',
            'auto_news_default_category_id', 'auto_news_default_author_id',
            'auto_news_cron_token', 'auto_news_last_source_index',
            'auto_news_alert_email', 'auto_news_last_alert_at',
        ];
        // Bancos antigos podem não ter as colunas do alerta por e-mail
        $atual = self::get();
        foreach (['auto_news_alert_email' => 'VARCHAR(150)', 'auto_news_last_alert_at' => 'DATETIME'] as $nova => $tipo) {
            if ($atual && !array_key_exists($nova, $atual)) {
                Database::pdo()->exec("ALTER TABLE settings ADD COLUMN {$nova} {$tipo} NULL");
            }
        }

        $sets = [];
        $params = [];
        foreach ($data as $coluna => $valor) {
            if (!in_array($coluna, $colunasPermitidas, true)) {
                continue;
            }
            $sets[] = "{$coluna} = ?";
            $params[] = $valor;
        }
        if (empty($sets)) {
            return;
        }
        $params[] = 1; // WHERE id = 1
        $sql = 'UPDATE settings SET ' . implode(', ', $sets) . ' WHERE id = ?';
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
    }
}
