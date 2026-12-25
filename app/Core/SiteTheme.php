<?php

namespace App\Core;

/**
 * Modelos de site por nicho. Cada modelo é um arquivo .json só com dados:
 * os que vêm com o sistema ficam em app/Themes e os instalados pelo painel
 * em storage/themes. Nada deles é executado como código.
 */
class SiteTheme
{
    public const PADRAO = 'noticias';

    private const CORES = ['color_dark', 'color_primary', 'color_secondary', 'color_light', 'color_menu'];
    private const TEXTOS = ['nome' => 60, 'descricao' => 200, 'blog' => 30, 'servicos' => 60, 'chamada' => 120, 'botao' => 40];

    private static ?array $temas = null;

    /** @return array<string, array> modelos por identificador, na ordem de exibição */
    public static function all(): array
    {
        if (self::$temas === null) {
            self::$temas = [];
            // Os do sistema vêm por último para um arquivo enviado não os substituir
            foreach ([ROOT_PATH . '/storage/themes', ROOT_PATH . '/app/Themes'] as $pasta) {
                foreach (glob($pasta . '/*.json') ?: [] as $arquivo) {
                    $slug = basename($arquivo, '.json');
                    $tema = self::validate((string) file_get_contents($arquivo));
                    if ($tema) {
                        self::$temas[$slug] = ['slug' => $slug] + $tema;
                    }
                }
            }
            uasort(self::$temas, fn($a, $b) => [$a['ordem'], $a['nome']] <=> [$b['ordem'], $b['nome']]);
        }
        return self::$temas;
    }

    public static function current(array $settings): array
    {
        $temas = self::all();
        return $temas[$settings['theme'] ?? ''] ?? $temas[self::PADRAO];
    }

    /** Confere o conteúdo de um modelo; devolve só os campos conhecidos, ou null. */
    public static function validate(string $json): ?array
    {
        $dados = json_decode($json, true);
        if (!is_array($dados) || empty($dados['nome'])) {
            return null;
        }
        $tema = [
            'ordem' => (int) ($dados['ordem'] ?? 50),
            'noticias' => !empty($dados['noticias']),
            'schema' => preg_match('/^[A-Za-z]{3,40}$/', (string) ($dados['schema'] ?? '')) ? $dados['schema'] : 'Organization',
        ];
        foreach (self::TEXTOS as $campo => $limite) {
            $tema[$campo] = mb_substr(trim((string) ($dados[$campo] ?? '')), 0, $limite);
        }
        foreach (self::CORES as $cor) {
            $valor = (string) ($dados['cores'][$cor] ?? '');
            if (!preg_match('/^#[0-9a-fA-F]{6}$/', $valor)) {
                return null;
            }
            $tema['cores'][$cor] = $valor;
        }
        $tema['fontes'] = [];
        foreach (['font_display', 'font_body'] as $fonte) {
            $valor = (string) ($dados['fontes'][$fonte] ?? '');
            if (preg_match('/^[A-Za-z0-9 ]{2,40}$/', $valor)) {
                $tema['fontes'][$fonte] = $valor;
            }
        }
        // CSS próprio do nicho; sem "<" não há como sair da tag <style>
        $css = (string) ($dados['css'] ?? '');
        $tema['css'] = strpos($css, '<') === false ? $css : '';
        return $tema;
    }

    /** Instala um modelo enviado pelo painel. Devolve o identificador ou null se for inválido. */
    public static function install(string $nomeArquivo, string $json): ?string
    {
        $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(pathinfo($nomeArquivo, PATHINFO_FILENAME))), '-');
        if ($slug === '' || is_file(ROOT_PATH . '/app/Themes/' . $slug . '.json') || !self::validate($json)) {
            return null;
        }
        $pasta = ROOT_PATH . '/storage/themes';
        if (!is_dir($pasta) && !@mkdir($pasta, 0775, true)) {
            return null;
        }
        if (file_put_contents($pasta . '/' . $slug . '.json', $json) === false) {
            return null;
        }
        self::$temas = null;
        return $slug;
    }
}
