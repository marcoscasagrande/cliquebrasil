<?php
/**
 * Gera um SQL de ajuste rápido (só UPDATE) pra corrigir o caminho da
 * imagem de destaque das matérias já importadas — sem precisar apagar
 * e reimportar tudo de novo.
 *
 * Usa a MESMA lógica de slug do import_legacy_edicao.php, então só
 * funciona corretamente se você já importou a versão do SQL que tinha
 * a correção do "slug regenerado a partir do título" (a de antes desta).
 * Se esse não for o seu caso, use o import_legacy_edicao.php normal.
 *
 * Como rodar: php patch_legacy_image_paths.php
 * Gera: legacy_image_paths_fix.sql (importe esse no phpMyAdmin)
 */

const SOURCE_HOST = 'localhost';
const SOURCE_DB   = 'old_import';
const SOURCE_USER = 'root';
const SOURCE_PASS = '';
const OUTPUT_FILE = __DIR__ . '/legacy_image_paths_fix.sql';

$pdo = new PDO(
    'mysql:host=' . SOURCE_HOST . ';dbname=' . SOURCE_DB . ';charset=latin1',
    SOURCE_USER,
    SOURCE_PASS,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

function slugify(string $text): string
{
    $text = mb_strtolower($text, 'UTF-8');
    $text = strtr($text, [
        'á'=>'a','à'=>'a','ã'=>'a','â'=>'a','ä'=>'a',
        'é'=>'e','è'=>'e','ê'=>'e','ë'=>'e',
        'í'=>'i','ì'=>'i','î'=>'i','ï'=>'i',
        'ó'=>'o','ò'=>'o','õ'=>'o','ô'=>'o','ö'=>'o',
        'ú'=>'u','ù'=>'u','û'=>'u','ü'=>'u',
        'ç'=>'c','ñ'=>'n',
    ]);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-');
}

function looksLikeRandomToken(string $url): bool
{
    if (strpos($url, '-') !== false || strpos($url, '_') !== false) {
        return false;
    }
    if (!preg_match('/^[a-zA-Z0-9]{6,20}$/', $url)) {
        return false;
    }
    return (bool) (preg_match('/[A-Z]/', $url) && preg_match('/[a-z]/', $url));
}

$rows = $pdo->query("SELECT * FROM edicao ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);

$usedSlugs = [];
$sql = [
    "SET NAMES utf8mb4;",
    "",
    "-- Aumenta o limite da coluna (alguns caminhos antigos passam de 255 caracteres)",
    "ALTER TABLE posts MODIFY COLUMN featured_image VARCHAR(500) DEFAULT NULL;",
    "",
];
$count = 0;

foreach ($rows as $row) {
    $title = trim($row['titulo'] ?? '');
    if ($title === '' || empty($row['imagem'])) {
        continue;
    }

    $oldUrlIsRandomToken = !empty($row['url']) && looksLikeRandomToken($row['url']);
    $baseSlug = (!empty($row['url']) && !$oldUrlIsRandomToken) ? slugify($row['url']) : slugify($title);
    if ($baseSlug === '') {
        $baseSlug = 'materia-' . $row['id'];
    }
    $slug = $baseSlug;
    $n = 2;
    while (isset($usedSlugs[$slug])) {
        $slug = $baseSlug . '-' . $n;
        $n++;
    }
    $usedSlugs[$slug] = true;

    $oldPath = trim($row['path'] ?? '', '/');
    $oldFolder = preg_replace('#^fotos/?#', '', $oldPath);
    $featuredImage = 'uploads/' . ($oldFolder !== '' ? $oldFolder . '/' : '') . $row['imagem'];

    $sql[] = sprintf(
        "UPDATE posts SET featured_image = %s WHERE slug = %s;",
        $pdo->quote($featuredImage),
        $pdo->quote($slug)
    );
    $count++;
}

file_put_contents(OUTPUT_FILE, implode("\n", $sql) . "\n");
echo "Gerado {$count} comandos UPDATE em " . OUTPUT_FILE . "\n";
