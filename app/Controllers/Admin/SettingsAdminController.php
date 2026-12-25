<?php

namespace App\Controllers\Admin;

use App\Core\AdminController;
use App\Core\Uploader;
use App\Core\Auth;
use App\Models\Setting;
use App\Models\AdminUser;

class SettingsAdminController extends AdminController
{
    protected string $section = 'configuracoes';

    /** Fontes do Google Fonts disponíveis para escolha no admin */
    public const FONT_OPTIONS = [
        'Oswald', 'Work Sans', 'Poppins', 'Montserrat', 'Playfair Display',
        'Bebas Neue', 'Roboto', 'Inter', 'Merriweather', 'Lora',
        'Raleway', 'Nunito', 'Rubik', 'Barlow Condensed', 'Anton',
    ];

    public function edit(): void
    {
        $this->view('settings/index', [
            'settings'    => Setting::get(),
            'fontOptions' => self::FONT_OPTIONS,
        ]);
    }

    public function update(): void
    {
        $current = Setting::get();
        $logo = Uploader::handle('logo_path') ?? ($current['logo_path'] ?? null);
        $favicon = Uploader::handle('favicon_path') ?? ($current['favicon_path'] ?? null);

        Setting::update([
            'site_name'        => trim($_POST['site_name'] ?? 'Clique Brasil'),
            'tagline'          => trim($_POST['tagline'] ?? ''),
            'logo_path'        => $logo,
            'favicon_path'     => $favicon,
            'phone'            => trim($_POST['phone'] ?? ''),
            'whatsapp'         => trim($_POST['whatsapp'] ?? ''),
            'address'          => trim($_POST['address'] ?? ''),
            'home_layout'      => $this->validLayoutSlug($_POST['home_layout'] ?? 'classico'),
            'show_categories_in_menu' => !empty($_POST['show_categories_in_menu']) ? 1 : 0,
            'instagram_url'    => trim($_POST['instagram_url'] ?? ''),
            'facebook_url'     => trim($_POST['facebook_url'] ?? ''),
            'cardapio_url'     => trim($_POST['cardapio_url'] ?? ''),
            'header_display'   => in_array($_POST['header_display'] ?? 'both', ['both','logo_only','name_only'], true) ? $_POST['header_display'] : 'both',
            'contact_email_to' => trim($_POST['contact_email_to'] ?? ''),
            'fb_pixel_id'      => trim($_POST['fb_pixel_id'] ?? ''),
            'ga_id'            => trim($_POST['ga_id'] ?? ''),
            'adsense_client_id'       => trim($_POST['adsense_client_id'] ?? ''),
            'adsense_in_article_code' => trim($_POST['adsense_in_article_code'] ?? ''),
            'google_site_verification' => trim($_POST['google_site_verification'] ?? ''),
            'bing_site_verification'   => trim($_POST['bing_site_verification'] ?? ''),
            'custom_head_code'         => trim($_POST['custom_head_code'] ?? ''),
            'color_dark'       => $this->sanitizeColor($_POST['color_dark'] ?? '', '#2B0805'),
            'color_primary'    => $this->sanitizeColor($_POST['color_primary'] ?? '', '#B98D42'),
            'color_secondary'  => $this->sanitizeColor($_POST['color_secondary'] ?? '', '#E3C685'),
            'color_light'      => $this->sanitizeColor($_POST['color_light'] ?? '', '#F2EEE3'),
            'color_menu'       => $this->sanitizeColor($_POST['color_menu'] ?? '', '#0B1F33'),
            'font_display'     => in_array($_POST['font_display'] ?? '', self::FONT_OPTIONS, true) ? $_POST['font_display'] : 'Oswald',
            'font_body'        => in_array($_POST['font_body'] ?? '', self::FONT_OPTIONS, true) ? $_POST['font_body'] : 'Work Sans',
            'smtp_host'        => trim($_POST['smtp_host'] ?? ''),
            'smtp_port'        => trim($_POST['smtp_port'] ?? ''),
            'smtp_user'        => trim($_POST['smtp_user'] ?? ''),
            // Campo vem vazio do formulário: vazio = manter a senha atual
            'smtp_pass'        => trim($_POST['smtp_pass'] ?? '') !== '' ? trim($_POST['smtp_pass']) : ($current['smtp_pass'] ?? ''),
            'smtp_secure'      => trim($_POST['smtp_secure'] ?? 'tls'),
        ]);

        $this->log('atualizou as Configurações do site');
        $this->flash('success', 'Configurações salvas.');
        $this->redirect('/admin/configuracoes');
    }

    public function updatePassword(): void
    {
        $user = Auth::user();
        $newPassword = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if (strlen($newPassword) < 8 || $newPassword !== $confirm) {
            $this->flash('error', 'A senha deve ter ao menos 8 caracteres e a confirmação deve ser igual.');
            $this->redirect('/admin/configuracoes');
            return;
        }

        AdminUser::updatePassword($user['id'], $newPassword);
        $this->log('trocou a própria senha');
        $this->flash('success', 'Senha atualizada com sucesso.');
        $this->redirect('/admin/configuracoes');
    }

    private function sanitizeColor(string $value, string $fallback): string
    {
        $value = trim($value);
        return preg_match('/^#[0-9a-fA-F]{6}$/', $value) ? $value : $fallback;
    }

    /**
     * Só aceita um nome de layout que exista de verdade em app/Views/layouts/.
     * Assim, se alguém adicionar uma pasta de layout nova, ela já vira uma
     * opção válida automaticamente — sem precisar mexer neste controller.
     */
    private function validLayoutSlug(string $slug): string
    {
        $slug = preg_replace('/[^a-z0-9_-]/', '', strtolower(trim($slug)));
        $dir = ROOT_PATH . '/app/Views/layouts/' . $slug;
        return ($slug !== '' && is_dir($dir)) ? $slug : 'classico';
    }
}
