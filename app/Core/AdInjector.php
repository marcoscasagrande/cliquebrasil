<?php

namespace App\Core;

/**
 * Insere um bloco de anúncio (ex: AdSense "in-article") no meio do
 * texto de uma matéria, sem precisar mexer no conteúdo salvo no banco.
 */
class AdInjector
{
    public static function intoContent(string $html, string $adCode): string
    {
        $adCode = trim($adCode);
        if ($adCode === '' || trim($html) === '') {
            return $html;
        }

        // Quebra o conteúdo em parágrafos (cada </p> marca o fim de um).
        $parts = preg_split('/(<\/p>)/i', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
        // $parts fica tipo: [texto1, "</p>", texto2, "</p>", ...]
        $paragraphCount = (int) floor(count($parts) / 2);

        // Só insere se a matéria tiver parágrafos suficientes — em textos
        // muito curtos, um anúncio no meio fica estranho e prejudica a leitura.
        if ($paragraphCount < 3) {
            return $html;
        }

        $insertAfterParagraph = (int) ceil($paragraphCount / 2);
        $adBlock = '<div class="in-article-ad">' . $adCode . '</div>';

        $rebuilt = '';
        $seenParagraphs = 0;
        for ($i = 0; $i < count($parts); $i += 2) {
            $rebuilt .= $parts[$i] ?? '';
            $rebuilt .= $parts[$i + 1] ?? ''; // o "</p>" correspondente
            if (isset($parts[$i + 1])) {
                $seenParagraphs++;
                if ($seenParagraphs === $insertAfterParagraph) {
                    $rebuilt .= $adBlock;
                }
            }
        }

        return $rebuilt;
    }
}
