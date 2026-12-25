<?php

// Sem configuração ainda: é uma instalação nova
if (!is_file(dirname(__DIR__) . '/config/config.php')) {
    require dirname(__DIR__) . '/app/install.php';
    exit;
}

require dirname(__DIR__) . '/config/config.php';
require dirname(__DIR__) . '/app/Core/helpers.php';

spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    if (strpos($class, $prefix) !== 0) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file = ROOT_PATH . '/app/' . str_replace('\\', '/', $relative) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

use App\Core\Router;

// Parâmetros de URL forjados (ex: ?q[]=x ou ?pagina=999999999999999999) davam erro 500
$_GET = array_filter($_GET, 'is_string');
if (isset($_GET['pagina'])) {
    $_GET['pagina'] = (string) min(100000, max(1, (int) $_GET['pagina']));
}

$router = new Router();

// ---- Site público ----
$router->get('/', 'HomeController@index');
$router->get('/empresa', 'PageController@empresa');
$router->get('/contato', 'ContactController@show');
$router->post('/contato', 'ContactController@send');
$router->get('/busca', 'SearchController@index');
$router->get('/blog', 'BlogController@index');
$router->get('/blog/feed.xml', 'BlogController@feed');
$router->get('/blog/categoria/{slug}', 'BlogController@category');
$router->get('/blog/tag/{slug}', 'BlogController@tag');
$router->get('/blog/{slug}', 'BlogController@show');
$router->get('/pagina/{slug}', 'PageController@show');
$router->get('/fornecedores', 'SupplierController@index');
$router->get('/equipe', 'TeamController@index');
$router->get('/sitemap.xml', 'SeoController@sitemap');

// ---- API JSON (pro app Android) ----
$router->get('/api/posts', 'ApiController@posts');
$router->get('/api/posts/{slug}', 'ApiController@postShow');
$router->get('/api/categories', 'ApiController@categories');
$router->get('/api/destaques', 'ApiController@highlights');
$router->get('/api/config', 'ApiController@config');
$router->get('/robots.txt', 'SeoController@robots');
$router->post('/franquia/contato', 'ContactController@sendFranchise');
$router->post('/newsletter', 'NewsletterController@subscribe');

// ---- Admin ----
$router->get('/admin/login', 'Admin\\AuthController@showLogin');
$router->post('/admin/login', 'Admin\\AuthController@login');
$router->get('/admin/logout', 'Admin\\AuthController@logout');
$router->get('/admin/esqueci-senha', 'Admin\\AuthController@showForgotPassword');
$router->post('/admin/esqueci-senha', 'Admin\\AuthController@sendResetLink');
$router->get('/admin/redefinir-senha', 'Admin\\AuthController@showResetPassword');
$router->post('/admin/redefinir-senha', 'Admin\\AuthController@resetPassword');

$router->get('/admin', 'Admin\\DashboardController@index');

$router->get('/admin/analytics', 'Admin\\AnalyticsAdminController@index');
$router->get('/admin/analytics/dados', 'Admin\\AnalyticsAdminController@data');
$router->get('/admin/analytics/ao-vivo', 'Admin\\AnalyticsAdminController@live');

$router->get('/admin/paginas', 'Admin\\PageAdminController@index');
$router->get('/admin/paginas/sistema/{id}', 'Admin\\PageAdminController@editSystem');
$router->post('/admin/paginas/sistema/{id}', 'Admin\\PageAdminController@updateSystem');
$router->get('/admin/paginas/nova', 'Admin\\PageAdminController@create');
$router->post('/admin/paginas/nova', 'Admin\\PageAdminController@store');
$router->get('/admin/paginas/{id}/editar', 'Admin\\PageAdminController@edit');
$router->post('/admin/paginas/{id}/editar', 'Admin\\PageAdminController@update');
$router->post('/admin/paginas/{id}/excluir', 'Admin\\PageAdminController@delete');
$router->post('/admin/paginas/{id}/pdfs', 'Admin\\PageAdminController@addAttachments');
$router->post('/admin/paginas/{id}/pdfs/{attachmentId}/excluir', 'Admin\\PageAdminController@deleteAttachment');

$router->get('/admin/blog', 'Admin\\PostAdminController@index');
$router->get('/admin/blog/novo', 'Admin\\PostAdminController@create');
$router->post('/admin/blog/novo', 'Admin\\PostAdminController@store');
$router->post('/admin/blog/preview', 'Admin\\PostAdminController@preview');
$router->get('/admin/blog/{id}/editar', 'Admin\\PostAdminController@edit');
$router->post('/admin/blog/{id}/editar', 'Admin\\PostAdminController@update');
$router->post('/admin/blog/{id}/status', 'Admin\\PostAdminController@toggleStatus');
$router->post('/admin/blog/{id}/destaque', 'Admin\\PostAdminController@toggleFeatured');
$router->post('/admin/blog/{id}/excluir', 'Admin\\PostAdminController@delete');
$router->post('/admin/blog/{id}/galeria', 'Admin\\PostAdminController@addGalleryImages');
$router->post('/admin/blog/{id}/galeria/{imageId}/excluir', 'Admin\\PostAdminController@deleteGalleryImage');
$router->post('/admin/blog/{id}/pdfs', 'Admin\\PostAdminController@addAttachments');
$router->post('/admin/blog/{id}/pdfs/{attachmentId}/excluir', 'Admin\\PostAdminController@deleteAttachment');

$router->get('/admin/categorias', 'Admin\\CategoryAdminController@index');
$router->post('/admin/categorias', 'Admin\\CategoryAdminController@store');
$router->post('/admin/categorias/{id}/excluir', 'Admin\\CategoryAdminController@delete');

$router->get('/admin/destaques', 'Admin\\FeaturedAdminController@index');
$router->post('/admin/destaques', 'Admin\\FeaturedAdminController@store');
$router->get('/admin/destaques/{id}/editar', 'Admin\\FeaturedAdminController@edit');
$router->post('/admin/destaques/{id}/editar', 'Admin\\FeaturedAdminController@update');
$router->post('/admin/destaques/{id}/excluir', 'Admin\\FeaturedAdminController@delete');

$router->get('/admin/equipe', 'Admin\\TeamAdminController@index');
$router->get('/admin/equipe/novo', 'Admin\\TeamAdminController@create');
$router->post('/admin/equipe/novo', 'Admin\\TeamAdminController@store');
$router->get('/admin/equipe/{id}/editar', 'Admin\\TeamAdminController@edit');
$router->post('/admin/equipe/{id}/editar', 'Admin\\TeamAdminController@update');
$router->post('/admin/equipe/{id}/excluir', 'Admin\\TeamAdminController@delete');

$router->get('/admin/banners', 'Admin\\BannerAdminController@index');
$router->post('/admin/banners', 'Admin\\BannerAdminController@store');
$router->post('/admin/banners/{id}/editar', 'Admin\\BannerAdminController@update');
$router->post('/admin/banners/{id}/status', 'Admin\\BannerAdminController@toggleActive');
$router->post('/admin/banners/{id}/excluir', 'Admin\\BannerAdminController@delete');

$router->get('/admin/fornecedores', 'Admin\\SupplierAdminController@index');
$router->get('/admin/fornecedores/novo', 'Admin\\SupplierAdminController@create');
$router->post('/admin/fornecedores/novo', 'Admin\\SupplierAdminController@store');
$router->get('/admin/fornecedores/{id}/editar', 'Admin\\SupplierAdminController@edit');
$router->post('/admin/fornecedores/{id}/editar', 'Admin\\SupplierAdminController@update');
$router->post('/admin/fornecedores/{id}/excluir', 'Admin\\SupplierAdminController@delete');
$router->post('/admin/fornecedores/{id}/pdfs', 'Admin\\SupplierAdminController@addAttachments');
$router->post('/admin/fornecedores/{id}/pdfs/{attachmentId}/excluir', 'Admin\\SupplierAdminController@deleteAttachment');

$router->get('/admin/depoimentos', 'Admin\\TestimonialAdminController@index');
$router->post('/admin/depoimentos', 'Admin\\TestimonialAdminController@store');
$router->get('/admin/depoimentos/{id}/editar', 'Admin\\TestimonialAdminController@edit');
$router->post('/admin/depoimentos/{id}/editar', 'Admin\\TestimonialAdminController@update');
$router->post('/admin/depoimentos/{id}/excluir', 'Admin\\TestimonialAdminController@delete');

$router->get('/admin/configuracoes', 'Admin\\SettingsAdminController@edit');
$router->post('/admin/configuracoes', 'Admin\\SettingsAdminController@update');
$router->post('/admin/configuracoes/senha', 'Admin\\SettingsAdminController@updatePassword');

$router->get('/admin/mensagens', 'Admin\\MessagesAdminController@index');
$router->post('/admin/mensagens/{id}/lida', 'Admin\\MessagesAdminController@read');
$router->post('/admin/mensagens/{id}/responder', 'Admin\\MessagesAdminController@reply');
$router->post('/admin/mensagens/{id}/excluir', 'Admin\\MessagesAdminController@delete');

$router->get('/admin/newsletter', 'Admin\\NewsletterAdminController@index');
$router->get('/admin/newsletter/exportar', 'Admin\\NewsletterAdminController@export');
$router->post('/admin/newsletter/{id}/excluir', 'Admin\\NewsletterAdminController@delete');

$router->get('/admin/backups', 'Admin\\BackupAdminController@index');
$router->post('/admin/backups/novo', 'Admin\\BackupAdminController@create');
$router->get('/admin/backups/baixar/{filename}', 'Admin\\BackupAdminController@download');

$router->get('/admin/modelos', 'Admin\\ThemeAdminController@index');
$router->post('/admin/modelos/instalar', 'Admin\\ThemeAdminController@install');
$router->post('/admin/modelos/ativar', 'Admin\\ThemeAdminController@activate');
$router->get('/admin/noticias-automaticas', 'Admin\\AutoNewsAdminController@index');
$router->post('/admin/noticias-automaticas/salvar', 'Admin\\AutoNewsAdminController@updateSettings');
$router->post('/admin/noticias-automaticas/rodar', 'Admin\\AutoNewsAdminController@runNow');
$router->post('/admin/noticias-automaticas/novo-token', 'Admin\\AutoNewsAdminController@regenerateToken');
$router->post('/admin/noticias-automaticas/fontes', 'Admin\\AutoNewsAdminController@storeSource');
$router->post('/admin/noticias-automaticas/fontes/{id}/editar', 'Admin\\AutoNewsAdminController@updateSource');
$router->post('/admin/noticias-automaticas/fontes/{id}/status', 'Admin\\AutoNewsAdminController@toggleSource');
$router->post('/admin/noticias-automaticas/fontes/{id}/excluir', 'Admin\\AutoNewsAdminController@deleteSource');
$router->post('/admin/noticias-automaticas/fontes/testar', 'Admin\\AutoNewsAdminController@testSources');

$router->get('/cron/noticias-automaticas', 'CronController@autoNoticias');

$router->get('/admin/diagnostico', 'Admin\\DiagnosticsAdminController@index');
$router->post('/admin/diagnostico/rodar', 'Admin\\DiagnosticsAdminController@runNow');
$router->get('/cron/diagnostico', 'CronController@diagnostico');

$router->get('/admin/usuarios', 'Admin\\UsersAdminController@index');
$router->get('/admin/logs', 'Admin\\LogAdminController@index');
$router->post('/admin/usuarios', 'Admin\\UsersAdminController@store');
$router->post('/admin/usuarios/{id}/papel', 'Admin\\UsersAdminController@updateRole');
$router->post('/admin/usuarios/{id}/usuario', 'Admin\\UsersAdminController@updateUsername');
$router->post('/admin/usuarios/{id}/nome', 'Admin\\UsersAdminController@updateName');
$router->post('/admin/usuarios/{id}/email', 'Admin\\UsersAdminController@updateEmail');
$router->post('/admin/usuarios/{id}/foto', 'Admin\\UsersAdminController@updateAvatar');
$router->post('/admin/usuarios/{id}/transferir-master', 'Admin\\UsersAdminController@transferMaster');
$router->post('/admin/usuarios/{id}/permissoes', 'Admin\\UsersAdminController@updatePermissions');
$router->post('/admin/usuarios/{id}/permissoes/limpar', 'Admin\\UsersAdminController@clearPermissions');
$router->post('/admin/usuarios/{id}/excluir', 'Admin\\UsersAdminController@delete');

$router->get('/admin/licenca', 'Admin\\LicenseAdminController@index');
$router->post('/admin/licenca', 'Admin\\LicenseAdminController@save');
$router->get('/admin/midia', 'Admin\\MediaAdminController@index');
$router->post('/admin/midia/enviar', 'Admin\\MediaAdminController@upload');
$router->post('/admin/midia/excluir', 'Admin\\MediaAdminController@delete');
$router->post('/admin/blog/{id}/versoes/{version}', 'Admin\\PostAdminController@restore');
$router->post('/admin/paginas/{id}/versoes/{version}', 'Admin\\PageAdminController@restore');

// Sem licença válida o site não abre; só o painel, para entrar e colar a chave
$caminho = '/' . trim((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
if (!preg_match('#^/admin(/|$)#', $caminho) && !\App\Core\License::valid()) {
    http_response_code(503);
    require ROOT_PATH . '/app/Views/locked.php';
    exit;
}

$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
