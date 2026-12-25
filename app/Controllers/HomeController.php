<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Page;
use App\Models\FeaturedItem;
use App\Models\Post;
use App\Models\Testimonial;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index(): void
    {
        // Cache simples da home, pra não bater no banco a cada visita.
        // IMPORTANTE: usa uma pasta DENTRO do projeto (não a pasta temporária
        // do sistema operacional) — em hospedagem compartilhada, vários sites
        // podem estar no mesmo servidor, e usar sys_get_temp_dir() faz todos
        // eles brigarem pelo mesmo arquivo de cache, sobrescrevendo um o do
        // outro sem parar. Isso já derrubou o servidor uma vez.
        $cacheDir = ROOT_PATH . '/storage/cache';
        $cacheFile = self::cacheFile();
        $cacheTime = 900; // 15 minutos

        if (is_file($cacheFile) && (time() - filemtime($cacheFile) < $cacheTime)) {
            $conteudoCache = @file_get_contents($cacheFile);
            $data = $conteudoCache !== false ? json_decode($conteudoCache, true) : null;
            if (is_array($data) && !empty($data)) {
                $this->view('home', $data);
                return;
            }
        }

        $settings = Setting::get();
        $layout = $settings['home_layout'] ?? 'classico';
        // Modelos fora de notícias só precisam do básico (ver theme-home.php)
        if (!\App\Core\SiteTheme::current($settings)['noticias']) {
            $layout = 'classico';
        }

        $page = Page::findBySlug('index');
        $featured = FeaturedItem::all();
        $testimonials = Testimonial::all();
        $banners = Banner::active();

        $data = [
            'page'         => $page,
            'featured'     => $featured,
            'testimonials' => $testimonials,
            'banners'      => $banners,
            'homeLayout'   => $layout,
        ];

        if ($layout === 'classico') {
            // Modelo clássico — só o essencial
            $data['posts'] = Post::published(3);
        } else {
            // Modelos com foco em notícias precisam de mais posts e categorias
            $data['latestPosts'] = Post::published(13);
            $data['categories'] = Category::mostActive();
            $data['mostReadPosts'] = Post::mostRead(7, 5);
            // Só o topo/hero da home prioriza quem está marcado como "Destaque"
            // no admin — o resto da página (listas, abas) continua puro por data.
            $data['heroPosts'] = Post::featuredThenLatest(5);

            $categoryPosts = [];
            // Só monta posts pras categorias que realmente aparecem no menu/tabs,
            // pra não gastar consulta à toa com categorias que não vão ser usadas.
            $categoriasLimitadas = array_slice($data['categories'], 0, 6);
            foreach ($categoriasLimitadas as $cat) {
                $categoryPosts[$cat['id']] = Post::publishedByCategory((int) $cat['id'], 4);
            }
            $data['categoryPosts'] = $categoryPosts;
        }

        $this->salvarCache($cacheDir, $cacheFile, $data);

        $this->view('home', $data);
    }

    private static function cacheFile(): string
    {
        return ROOT_PATH . '/storage/cache/home_data_cache.json';
    }

    /** Chamado quando o conteúdo muda, pra home atualizar na hora */
    public static function limparCache(): void
    {
        if (is_file(self::cacheFile())) {
            @unlink(self::cacheFile());
        }
    }

    /**
     * Salva o cache com segurança: cria a pasta se faltar, usa trava de
     * arquivo (flock) pra evitar que dois acessos simultâneos escrevam ao
     * mesmo tempo, e nunca deixa uma falha de cache derrubar a página —
     * na pior das hipóteses, o cache simplesmente não é salvo dessa vez.
     */
    private function salvarCache(string $cacheDir, string $cacheFile, array $data): void
    {
        if (!is_dir($cacheDir)) {
            @mkdir($cacheDir, 0775, true);
        }
        if (!is_dir($cacheDir) || !is_writable($cacheDir)) {
            return; // sem permissão de escrita — segue sem cache, sem quebrar nada
        }

        $json = json_encode($data);
        if ($json === false) {
            return; // conteúdo não serializável — não grava cache quebrado
        }

        $handle = @fopen($cacheFile, 'c');
        if ($handle === false) {
            return;
        }
        if (flock($handle, LOCK_EX | LOCK_NB)) {
            ftruncate($handle, 0);
            fwrite($handle, $json);
            fflush($handle);
            flock($handle, LOCK_UN);
        }
        fclose($handle);
    }
}
