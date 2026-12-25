<?php

namespace App\Core;

/** Páginas montadas em blocos. Ficam no próprio campo de conteúdo, marcadas com <!--blocos:...--> */
class Blocks
{
    private const TYPES = ['destaque', 'texto', 'imagem_texto', 'cartoes', 'depoimento', 'chamada', 'galeria'];

    public static function encode(string $json): ?string
    {
        $blocks = json_decode($json, true);
        if (!is_array($blocks)) {
            return null;
        }
        $blocks = array_values(array_filter($blocks, fn($b) => is_array($b) && in_array($b['type'] ?? '', self::TYPES, true)));
        return $blocks ? '<!--blocos:' . base64_encode(json_encode($blocks)) . '-->' : null;
    }

    public static function decode(?string $content): array
    {
        if (!preg_match('/^<!--blocos:([A-Za-z0-9+\/=]+)-->$/', (string) $content, $m)) {
            return [];
        }
        return json_decode((string) base64_decode($m[1]), true) ?: [];
    }

    private static function text($value): string
    {
        return nl2br(htmlspecialchars(is_string($value) ? $value : ''));
    }

    private static function url($value): string
    {
        $value = trim(is_string($value) ? $value : '');
        if (preg_match('#^uploads/[\w.\-]+$#', $value)) {
            return htmlspecialchars(BASE_URL . '/' . $value);
        }
        return preg_match('#^(https?://|mailto:|tel:|/(?!/))#i', $value) ? htmlspecialchars($value) : '';
    }

    /** Devolve o HTML da página; conteúdo do editor comum passa direto. */
    public static function render(?string $content): string
    {
        $blocks = self::decode($content);
        if (!$blocks) {
            return (string) $content;
        }
        $html = '';
        foreach ($blocks as $b) {
            $title = !empty($b['title']) ? '<h2>' . self::text($b['title']) . '</h2>' : '';
            $text = !empty($b['text']) ? '<p>' . self::text($b['text']) . '</p>' : '';
            $image = self::url($b['image'] ?? '');
            $img = $image ? '<img src="' . $image . '" alt="' . htmlspecialchars((string) ($b['title'] ?? '')) . '" loading="lazy">' : '';
            $link = self::url($b['link'] ?? '');
            $button = $link && !empty($b['button']) ? '<a class="bloco-botao" href="' . $link . '">' . self::text($b['button']) . '</a>' : '';
            $lines = array_filter(array_map('trim', explode("\n", (string) ($b['items'] ?? ''))));

            switch ($b['type']) {
                case 'destaque':
                    $inner = $img . '<div>' . $title . $text . $button . '</div>';
                    break;
                case 'imagem_texto':
                    $inner = $img . '<div>' . $title . $text . $button . '</div>';
                    break;
                case 'cartoes':
                    $inner = $title . '<div class="bloco-grade">';
                    foreach ($lines as $line) {
                        [$head, $body] = array_pad(explode('|', $line, 2), 2, '');
                        $inner .= '<div class="bloco-cartao"><h3>' . self::text(trim($head)) . '</h3><p>' . self::text(trim($body)) . '</p></div>';
                    }
                    $inner .= '</div>';
                    break;
                case 'depoimento':
                    $inner = '<blockquote>' . self::text($b['text'] ?? '') . '<cite>' . self::text($b['title'] ?? '') . '</cite></blockquote>';
                    break;
                case 'galeria':
                    $inner = $title . '<div class="bloco-grade">';
                    foreach ($lines as $line) {
                        if ($src = self::url($line)) {
                            $inner .= '<img src="' . $src . '" alt="" loading="lazy">';
                        }
                    }
                    $inner .= '</div>';
                    break;
                default:
                    $inner = $title . $text . $button;
            }
            $html .= '<div class="bloco bloco-' . $b['type'] . '">' . $inner . '</div>';
        }
        return $html;
    }
}
