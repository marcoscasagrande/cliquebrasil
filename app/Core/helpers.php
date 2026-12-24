<?php
/**
 * Pequenas funções auxiliares com fallback, para o site não quebrar
 * caso a extensão mbstring não esteja habilitada na hospedagem
 * (a grande maioria dos planos cPanel já vem com ela ativa).
 */

if (!function_exists('bh_first_letter')) {
    function bh_first_letter(string $text): string
    {
        if (function_exists('mb_substr')) {
            return mb_substr($text, 0, 1, 'UTF-8');
        }
        return substr($text, 0, 1);
    }
}

if (!function_exists('bh_truncate')) {
    function bh_truncate(string $text, int $length, string $suffix = '…'): string
    {
        if (function_exists('mb_strimwidth')) {
            return mb_strimwidth($text, 0, $length, $suffix, 'UTF-8');
        }
        return strlen($text) > $length ? substr($text, 0, $length) . $suffix : $text;
    }
}

if (!function_exists('bh_contrast_text')) {
    /**
     * Dada uma cor de fundo (hex, ex: '#2B0805'), devolve a cor de texto
     * (clara ou escura) que garante boa leitura em cima dela. Usa a fórmula
     * de luminância relativa (WCAG) — evita casos como texto branco em
     * cima de um fundo que o usuário deixou claro sem querer.
     *
     * @param string $hex Cor de fundo em hex (com ou sem #)
     * @param string $light Cor a usar quando o fundo é escuro (padrão: quase-branco)
     * @param string $dark  Cor a usar quando o fundo é claro (padrão: quase-preto)
     */
    function bh_contrast_text(string $hex, string $light = '#FDFBF7', string $dark = '#1A1A1A'): string
    {
        $hex = ltrim(trim($hex), '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        if (!preg_match('/^[0-9a-fA-F]{6}$/', $hex)) {
            return $dark; // cor inválida — assume fundo claro (mais comum) por segurança
        }

        $r = hexdec(substr($hex, 0, 2)) / 255;
        $g = hexdec(substr($hex, 2, 2)) / 255;
        $b = hexdec(substr($hex, 4, 2)) / 255;

        // Fórmula de luminância relativa (WCAG 2.x)
        $toLinear = function (float $c): float {
            return $c <= 0.03928 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4;
        };
        $luminance = 0.2126 * $toLinear($r) + 0.7152 * $toLinear($g) + 0.0722 * $toLinear($b);

        // Fundo com luminância alta (claro) -> texto escuro. Fundo escuro -> texto claro.
        return $luminance > 0.45 ? $dark : $light;
    }
}

if (!function_exists('bh_image_url')) {
    /**
     * Monta a URL de exibição de uma imagem, seja ela local (salva em
     * public/uploads/...) ou uma URL externa completa (ex: foto trazida
     * de outro site pelo robô de notícias). Usar SEMPRE essa função em
     * vez de concatenar "BASE_URL . '/' . $caminho" na mão — do jeito
     * antigo, uma imagem externa virava um link quebrado tipo
     * "seusite.com/https://outrosite.com/foto.jpg".
     *
     * Se não houver imagem nenhuma, devolve a imagem de fallback
     * (fundo verde + logo do site), a não ser que $fallback seja false.
     */
    function bh_image_url(?string $path, bool $fallback = true): ?string
    {
        $path = trim((string) $path);
        if ($path === '') {
            return $fallback ? (BASE_URL . '/assets/img/sem-foto.jpg') : null;
        }
        if (preg_match('#^https?://#i', $path)) {
            return $path; // já é uma URL completa (imagem externa) — usa direto
        }
        return BASE_URL . '/' . ltrim($path, '/');
    }
}

if (!function_exists('bh_pagination_range')) {
    /**
     * Monta a lista de páginas a exibir, com reticências quando há muitas.
     * Ex: página 7 de 20 → [1, '…', 5, 6, 7, 8, 9, '…', 20]
     * Retorna um array de inteiros (números de página) e strings '…'.
     */
    function bh_pagination_range(int $current, int $total, int $edge = 1, int $around = 2): array
    {
        if ($total <= 1) {
            return [1];
        }

        $pages = [];
        for ($i = 1; $i <= $total; $i++) {
            $isEdge = $i <= $edge || $i > $total - $edge;
            $isAroundCurrent = abs($i - $current) <= $around;

            if ($isEdge || $isAroundCurrent) {
                $pages[] = $i;
            } elseif (end($pages) !== '…') {
                $pages[] = '…';
            }
        }

        return $pages;
    }
}
