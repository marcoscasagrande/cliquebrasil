<?php

namespace App\Core;

/**
 * Upload de imagens para /public/uploads, com otimização automática:
 * redimensiona imagens muito grandes, corrige a rotação de fotos de
 * celular (EXIF) e converte para WebP — formato mais leve, com qualidade
 * visual muito parecida com JPEG/PNG, mas 25-35% menor em média.
 *
 * Se a extensão GD do PHP (ou o suporte a WebP dentro dela) não estiver
 * disponível na hospedagem, a imagem é salva sem otimizar/converter em
 * vez de dar erro — então nada quebra.
 */
class Uploader
{
    private static array $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

    /** Lado máximo (largura ou altura) depois de otimizado */
    private const MAX_DIMENSION = 1600;

    /** Qualidade da recompressão (0-100) */
    private const QUALITY = 82;

    /**
     * Processa vários arquivos enviados de uma vez (campo tipo
     * `name="images[]" multiple`). Cada imagem passa pela mesma
     * otimização (redimensionar + WebP) do upload único.
     * @return string[] caminhos relativos salvos (ex: 'uploads/img_xxx.webp')
     */
    public static function handleMultiple(string $inputName): array
    {
        if (empty($_FILES[$inputName]) || empty($_FILES[$inputName]['name'][0])) {
            return [];
        }

        $files = $_FILES[$inputName];
        $count = count($files['name']);
        $saved = [];

        for ($i = 0; $i < $count; $i++) {
            if ($files['error'][$i] !== UPLOAD_ERR_OK) {
                continue;
            }

            $ext = strtolower(pathinfo($files['name'][$i], PATHINFO_EXTENSION));
            if (!in_array($ext, self::$allowed, true)) {
                continue;
            }

            if (!is_dir(UPLOADS_PATH)) {
                mkdir(UPLOADS_PATH, 0755, true);
            }

            $filename = uniqid('img_', true) . '.' . $ext;
            $destination = UPLOADS_PATH . '/' . $filename;

            if (move_uploaded_file($files['tmp_name'][$i], $destination)) {
                $finalName = self::optimize($destination, $ext, $filename);
                $saved[] = 'uploads/' . $finalName;
            }
        }

        return $saved;
    }

    /**
     * Processa vários arquivos PDF enviados de uma vez (campo tipo
     * `name="pdf_files[]" multiple`). Não passa pela otimização de
     * imagem — é salvo do jeito que veio.
     * @return array<int,array{path:string,size:int,name:string}>
     */
    public static function handleMultiplePdf(string $inputName): array
    {
        if (empty($_FILES[$inputName]) || empty($_FILES[$inputName]['name'][0])) {
            return [];
        }

        $files = $_FILES[$inputName];
        $count = count($files['name']);
        $saved = [];

        for ($i = 0; $i < $count; $i++) {
            if ($files['error'][$i] !== UPLOAD_ERR_OK) {
                continue;
            }

            $ext = strtolower(pathinfo($files['name'][$i], PATHINFO_EXTENSION));
            // Confere o conteúdo, não só a extensão do nome
            if ($ext !== 'pdf' || file_get_contents($files['tmp_name'][$i], false, null, 0, 5) !== '%PDF-') {
                continue;
            }

            if (!is_dir(UPLOADS_PATH)) {
                mkdir(UPLOADS_PATH, 0755, true);
            }

            $filename = uniqid('doc_', true) . '.pdf';
            $destination = UPLOADS_PATH . '/' . $filename;

            if (move_uploaded_file($files['tmp_name'][$i], $destination)) {
                $saved[] = [
                    'path' => 'uploads/' . $filename,
                    'size' => filesize($destination) ?: 0,
                    'name' => $files['name'][$i],
                ];
            }
        }

        return $saved;
    }

    public static function handle(string $inputName): ?string
    {
        if (empty($_FILES[$inputName]['name'])) {
            return null;
        }

        $file = $_FILES[$inputName];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, self::$allowed, true)) {
            return null;
        }

        if (!is_dir(UPLOADS_PATH)) {
            mkdir(UPLOADS_PATH, 0755, true);
        }

        $filename = uniqid('img_', true) . '.' . $ext;
        $destination = UPLOADS_PATH . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            return null;
        }

        $finalRelativePath = self::optimize($destination, $ext, $filename);

        return 'uploads/' . $finalRelativePath;
    }

    /**
     * Redimensiona, corrige orientação e converte para WebP quando possível.
     * Retorna o nome final do arquivo (pode ter mudado a extensão para .webp).
     */
    private static function optimize(string $path, string $ext, string $filename): string
    {
        // gif não é processado aqui, para não quebrar gifs animados
        if ($ext === 'gif' || !extension_loaded('gd')) {
            return $filename;
        }

        $size = @getimagesize($path);
        if (!$size) {
            return $filename;
        }
        [$width, $height] = $size;
        if (!$width || !$height) {
            return $filename;
        }

        // Fotos grandes precisam de bastante memória pra serem redimensionadas
        $limite = ini_get('memory_limit');
        if ($limite !== '-1' && (int) $limite < 256 && stripos($limite, 'G') === false) {
            @ini_set('memory_limit', '256M');
        }

        $image = null;
        switch ($ext) {
            case 'jpg':
            case 'jpeg':
                $image = @imagecreatefromjpeg($path);
                break;
            case 'png':
                $image = @imagecreatefrompng($path);
                break;
            case 'webp':
                if (function_exists('imagecreatefromwebp')) {
                    $image = @imagecreatefromwebp($path);
                }
                break;
        }

        if (!$image) {
            return $filename;
        }

        // Corrige orientação de fotos tiradas com celular (EXIF), quando disponível
        if ($ext === 'jpg' || $ext === 'jpeg') {
            $image = self::fixOrientation($path, $image);
            // A rotação pode inverter largura e altura
            $width = imagesx($image);
            $height = imagesy($image);
        }

        // PNG com paleta de cores gera erro fatal na conversão pra WebP
        if (!imageistruecolor($image)) {
            imagepalettetotruecolor($image);
        }

        // PNG pode ter transparência — preserva o canal alpha
        $hasAlpha = ($ext === 'png');
        if ($hasAlpha) {
            imagealphablending($image, false);
            imagesavealpha($image, true);
        }

        if ($width > self::MAX_DIMENSION || $height > self::MAX_DIMENSION) {
            $ratio = min(self::MAX_DIMENSION / $width, self::MAX_DIMENSION / $height);
            $newWidth = (int) round($width * $ratio);
            $newHeight = (int) round($height * $ratio);

            $resized = imagecreatetruecolor($newWidth, $newHeight);

            if ($hasAlpha) {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
            }

            imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            imagedestroy($image);
            $image = $resized;
        }

        // Converte para WebP quando o servidor suporta — formato mais leve
        if (function_exists('imagewebp')) {
            $webpFilename = preg_replace('/\.[^.]+$/', '', $filename) . '.webp';
            $webpPath = UPLOADS_PATH . '/' . $webpFilename;

            if (imagewebp($image, $webpPath, self::QUALITY)) {
                imagedestroy($image);
                if ($webpPath !== $path) { // se a entrada já era webp, é o mesmo arquivo
                    @unlink($path);
                }
                return $webpFilename;
            }
        }

        // Sem suporte a WebP no servidor: salva otimizado no formato original
        switch ($ext) {
            case 'jpg':
            case 'jpeg':
                imagejpeg($image, $path, self::QUALITY);
                break;
            case 'png':
                imagepng($image, $path, 6);
                break;
            case 'webp':
                imagewebp($image, $path, self::QUALITY);
                break;
        }

        imagedestroy($image);
        return $filename;
    }

    /** @param resource|\GdImage $image */
    private static function fixOrientation(string $path, $image)
    {
        if (!function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($path);
        if (!$exif || empty($exif['Orientation'])) {
            return $image;
        }

        switch ($exif['Orientation']) {
            case 3:
                return imagerotate($image, 180, 0);
            case 6:
                return imagerotate($image, -90, 0);
            case 8:
                return imagerotate($image, 90, 0);
            default:
                return $image;
        }
    }

    /**
     * Baixa uma imagem de uma URL externa e salva em uploads, passando
     * pela mesma otimização (redimensionar + WebP) do upload normal.
     * Usado pelo robô de notícias, pra guardar a foto no próprio site em
     * vez de linkar direto pra outra fonte (se o site original apagar ou
     * trocar a imagem depois, a sua para de funcionar — hospedar aqui
     * evita isso).
     *
     * Tem limite de tamanho (8 MB) e timeout curto (10s), pra não travar
     * o robô numa imagem gigante ou um servidor lento.
     *
     * @return string|null caminho relativo salvo (ex: 'uploads/img_xxx.webp'), ou null se falhar
     */
    public static function downloadFromUrl(string $url, int $minWidth = 0): ?string
    {
        if (!preg_match('#^https?://#i', $url)) {
            return null;
        }

        $context = stream_context_create([
            'http' => [
                'header' => "User-Agent: Mozilla/5.0\r\n",
                'timeout' => 10,
                'follow_location' => 1,
                'max_redirects' => 3,
            ],
        ]);

        // Baixa em partes, com limite de tamanho, pra não estourar memória
        // com uma imagem gigante ou um link malicioso apontando pra um
        // arquivo enorme.
        $stream = @fopen($url, 'rb', false, $context);
        if (!$stream) {
            return null;
        }

        $maxBytes = 8 * 1024 * 1024; // 8 MB
        $conteudo = '';
        while (!feof($stream) && strlen($conteudo) < $maxBytes) {
            $conteudo .= fread($stream, 65536);
        }
        fclose($stream);

        if ($conteudo === '' || strlen($conteudo) >= $maxBytes) {
            return null; // vazio ou grande demais — melhor não usar
        }

        $info = @getimagesizefromstring($conteudo);
        if (!$info) {
            return null; // não é uma imagem de verdade
        }
        if ($info[0] < $minWidth) {
            return null; // miniatura ou pixel de rastreamento
        }

        $extMap = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
            'image/gif'  => 'gif',
        ];
        $ext = $extMap[$info['mime']] ?? null;
        if (!$ext) {
            return null; // formato não suportado (ex: svg)
        }

        if (!is_dir(UPLOADS_PATH)) {
            mkdir(UPLOADS_PATH, 0755, true);
        }

        $filename = uniqid('auto_', true) . '.' . $ext;
        $destination = UPLOADS_PATH . '/' . $filename;

        if (@file_put_contents($destination, $conteudo) === false) {
            return null;
        }

        $finalName = self::optimize($destination, $ext, $filename);
        return 'uploads/' . $finalName;
    }
}
