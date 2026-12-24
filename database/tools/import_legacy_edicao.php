<?php
/**
 * Migração do banco antigo (tabela `edicao`) para o schema novo do Clique Brasil.
 *
 * Como rodar:
 *   1. Importe o dump antigo num banco separado, ex: `old_site`
 *      mysql -u root old_site < edicao.sql
 *   2. Ajuste as constantes abaixo (SOURCE_*) com os dados desse banco.
 *   3. Rode: php import_legacy_edicao.php
 *   4. Isso gera dois arquivos na mesma pasta:
 *      - legacy_import.sql       -> importe no banco do Clique Brasil (phpMyAdmin)
 *      - legacy_images_report.csv -> lista de onde cada imagem estava no site
 *                                     antigo e o nome que ela precisa ter ao
 *                                     ser reenviada pra aparecer sozinha.
 *
 * O que o script faz:
 *   - Lê todas as categorias usadas e cria elas no formato novo (id são
 *     recriados, mapeados por slug).
 *   - Migra cada matéria (`edicao`) para `posts`, preservando a slug antiga
 *     (campo `url`), convertendo o HTML do corpo, data de publicação,
 *     destaque, e status (postar=yes -> published, no -> draft).
 *   - Cria uma conta de autor (admin_users, role=editor, senha aleatória
 *     que ninguém usa pra logar) pra cada assinatura diferente encontrada,
 *     só pra manter o "Por Fulano" nas matérias.
 *   - NÃO importa as imagens em si (o dump SQL não contém os arquivos,
 *     só os caminhos) — por isso gera o relatório CSV separado.
 */

// ---------------- CONFIGURAÇÃO ----------------
const SOURCE_HOST = 'localhost';
const SOURCE_DB   = 'old_import';
const SOURCE_USER = 'root';
const SOURCE_PASS = '';

const OUTPUT_SQL_FILE = __DIR__ . '/legacy_import.sql';
const OUTPUT_CSV_FILE = __DIR__ . '/legacy_images_report.csv';

// (as imagens agora mantêm a mesma pasta/nome do site antigo — ver função de imagem mais abaixo)
// ------------------------------------------------

// IMPORTANTE: o banco antigo está com a coluna marcada como latin1, mas o
// texto salvo dentro já é UTF-8 de verdade (era comum em sites PHP antigos
// que não configuravam o charset da conexão ao inserir). Por isso conectamos
// pedindo latin1 explicitamente — isso faz o MySQL devolver os bytes crus,
// sem tentar "converter" de latin1 pra utf8mb4 (o que bagunçaria os acentos,
// tipo "ã" virando "Ã£"). Os bytes crus já são UTF-8 válido.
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

function cleanContent(?string $html): string
{
    if (!$html) {
        return '';
    }
    // Tira o wrapper <!DOCTYPE html><html><head></head><body>...</body></html>
    // que o editor antigo salvava em volta do texto de cada matéria.
    $html = preg_replace('/^\s*<!DOCTYPE[^>]*>/i', '', $html);
    $html = preg_replace('/<\/?html[^>]*>/i', '', $html);
    $html = preg_replace('/<head[^>]*>.*?<\/head>/is', '', $html);
    $html = preg_replace('/<\/?body[^>]*>/i', '', $html);
    return trim($html);
}

function excerptFrom(?string $intro, string $cleanedContent): string
{
    $text = trim(strip_tags($intro ?? ''));
    if ($text === '') {
        $text = trim(strip_tags($cleanedContent));
    }
    $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');
    $text = preg_replace('/\s+/', ' ', $text);
    if (mb_strlen($text) > 295) {
        $text = mb_substr($text, 0, 295) . '…';
    }
    return $text;
}

function titleCaseSlug(string $slug): string
{
    $words = preg_split('/[-_]+/', $slug);
    return implode(' ', array_map('ucfirst', $words));
}

function looksLikeRandomToken(string $url): bool
{
    // Sinaliza URLs tipo "Efcs1rFN8sCS" (letras maiúsculas/minúsculas misturadas,
    // sem hífen, sem palavras) em vez de slugs descritivos tipo
    // "presidente-anuncia-nova-lei". O site antigo tinha as duas formas
    // misturadas — aqui a gente troca só as aleatórias por um slug de verdade.
    if (strpos($url, '-') !== false || strpos($url, '_') !== false) {
        return false; // já tem hífen/underscore = provavelmente é um slug descritivo de verdade
    }
    if (!preg_match('/^[a-zA-Z0-9]{6,20}$/', $url)) {
        return false;
    }
    // Tem letra maiúscula E minúscula misturada = forte sinal de token gerado
    // por sistema (tipo "Efcs1rFN8sCS"), não digitado por humano.
    $hasUpper = preg_match('/[A-Z]/', $url);
    $hasLower = preg_match('/[a-z]/', $url);
    return (bool) ($hasUpper && $hasLower);
}

// ---------------- 1. Categorias ----------------
$catRows = $pdo->query(
    "SELECT DISTINCT categoria FROM edicao WHERE categoria IS NOT NULL AND categoria != '' ORDER BY categoria"
)->fetchAll(PDO::FETCH_COLUMN);

$categoryMap = []; // slug antigo => ['name' => ..., 'slug' => ...]
foreach ($catRows as $catSlugRaw) {
    $slug = slugify($catSlugRaw);
    if ($slug === '') {
        continue;
    }
    $categoryMap[$catSlugRaw] = [
        'slug' => $slug,
        'name' => titleCaseSlug($slug),
    ];
}

// ---------------- 2. Autores (bylines) ----------------
$editorRows = $pdo->query(
    "SELECT DISTINCT editor FROM edicao WHERE editor IS NOT NULL AND editor != '' ORDER BY editor"
)->fetchAll(PDO::FETCH_COLUMN);

$authorMap = []; // nome antigo => username gerado
foreach ($editorRows as $editorName) {
    $username = 'legado_' . slugify($editorName);
    $username = substr($username, 0, 55);
    $authorMap[$editorName] = [
        'username' => $username,
        'name'     => trim($editorName) !== '' ? mb_convert_case(trim($editorName), MB_CASE_TITLE, 'UTF-8') : 'Redação',
    ];
}

// ---------------- 3. Monta o SQL de saída ----------------
$sql = [];
$sql[] = "-- Importação do conteúdo do site antigo pro Clique Brasil";
$sql[] = "-- Gerado automaticamente por database/tools/import_legacy_edicao.php";
$sql[] = "-- Rode isso DEPOIS do schema.sql normal (precisa das tabelas já existirem).";
$sql[] = "SET NAMES utf8mb4;";
$sql[] = "";
$sql[] = "-- Aumenta o limite da coluna (alguns caminhos antigos passam de 255 caracteres)";
$sql[] = "ALTER TABLE posts MODIFY COLUMN featured_image VARCHAR(500) DEFAULT NULL;";
$sql[] = "";

// --- categorias (INSERT IGNORE pra não duplicar se a categoria já existir) ---
$sql[] = "-- Categorias";
foreach ($categoryMap as $cat) {
    $sql[] = sprintf(
        "INSERT IGNORE INTO categories (name, slug) VALUES (%s, %s);",
        $pdo->quote($cat['name']),
        $pdo->quote($cat['slug'])
    );
}
$sql[] = "";

// --- autores legados ---
$sql[] = "-- Autores (contas sem uso de login — senha aleatória, só pra manter a assinatura nas matérias)";
foreach ($authorMap as $editorName => $author) {
    $randomHash = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
    $sql[] = sprintf(
        "INSERT IGNORE INTO admin_users (name, username, password_hash, role, email) VALUES (%s, %s, %s, 'editor', %s);",
        $pdo->quote($author['name']),
        $pdo->quote($author['username']),
        $pdo->quote($randomHash),
        $pdo->quote($author['username'] . '@legado.local')
    );
}
$sql[] = "";

// --- posts ---
$sql[] = "-- Matérias";

$rows = $pdo->query("SELECT * FROM edicao ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);

$usedSlugs = [];
$csvRows = [['id_antigo', 'slug', 'titulo', 'slug_regenerado_do_titulo', 'caminho_antigo_completo', 'caminho_novo_completo']];
$skipped = 0;
$imported = 0;
$regeneratedSlugs = 0;

foreach ($rows as $row) {
    $title = trim($row['titulo'] ?? '');
    if ($title === '') {
        $skipped++;
        continue; // sem título não dá pra publicar
    }

    // Slug: reaproveita o `url` antigo (já vem em formato de slug);
    // se vier vazio, gera a partir do título.
    // Slug: reaproveita o `url` antigo (já vem em formato de slug) — a
    // não ser que ele seja um código aleatório tipo "Efcs1rFN8sCS" (muito
    // comum no site antigo), caso em que geramos um slug de verdade a
    // partir do título, bem mais legível e melhor pra SEO.
    $oldUrlIsRandomToken = !empty($row['url']) && looksLikeRandomToken($row['url']);
    if (!empty($row['url']) && !$oldUrlIsRandomToken) {
        $baseSlug = slugify($row['url']);
    } else {
        $baseSlug = slugify($title);
    }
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

    $content = cleanContent($row['edicao'] ?? '');
    $excerpt = excerptFrom($row['texto_introdutorio'] ?? '', $content);

    $status = ($row['postar'] ?? 'no') === 'yes' ? 'published' : 'draft';
    $isFeatured = ($row['destaque'] ?? 'no') === 'yes' ? 1 : 0;
    $publishedAt = !empty($row['data']) ? $row['data'] : null;

    $categoryId = null;
    $catRef = null;
    if (!empty($row['categoria']) && isset($categoryMap[$row['categoria']])) {
        // No banco novo os ids de categoria são recriados; resolvemos por
        // slug com uma subquery, pra não depender da ordem de inserção.
        $catRef = $categoryMap[$row['categoria']]['slug'];
    }

    $authorRef = null;
    if (!empty($row['editor']) && isset($authorMap[$row['editor']])) {
        $authorRef = $authorMap[$row['editor']]['username'];
    }

    // Imagem: não migramos o arquivo em si (o dump não traz o binário),
    // mas mantemos EXATAMENTE a mesma pasta e nome de arquivo que o site
    // antigo usava (só trocando o "fotos/" do começo por "uploads/") —
    // assim, pra recuperar as fotos, basta copiar a pasta `fotos/` inteira
    // do servidor antigo pra dentro de `public/uploads/` no site novo,
    // sem precisar renomear nenhum arquivo um por um.
    $featuredImage = null;
    if (!empty($row['imagem'])) {
        $oldPath = trim($row['path'] ?? '', '/'); // ex: "fotos/05OLdeOQuwmf"
        $oldFolder = preg_replace('#^fotos/?#', '', $oldPath); // ex: "05OLdeOQuwmf"
        $featuredImage = 'uploads/' . ($oldFolder !== '' ? $oldFolder . '/' : '') . $row['imagem'];

        $oldFullPath = 'fotos/' . ($oldFolder !== '' ? $oldFolder . '/' : '') . $row['imagem'];
        $csvRows[] = [$row['id'], $slug, $title, $oldUrlIsRandomToken ? 'sim' : 'não', $oldFullPath, $featuredImage];
    }

    $imageAlt = trim($row['descricao_foto'] ?? '') ?: null;

    $categorySubquery = $catRef
        ? "(SELECT id FROM categories WHERE slug = " . $pdo->quote($catRef) . " LIMIT 1)"
        : "NULL";
    $authorSubquery = $authorRef
        ? "(SELECT id FROM admin_users WHERE username = " . $pdo->quote($authorRef) . " LIMIT 1)"
        : "NULL";

    $sql[] = sprintf(
        "INSERT IGNORE INTO posts (slug, title, excerpt, content, featured_image, image_alt, is_featured, category_id, author_id, status, published_at) VALUES (%s, %s, %s, %s, %s, %s, %d, %s, %s, %s, %s);",
        $pdo->quote($slug),
        $pdo->quote(mb_substr($title, 0, 219)),
        $pdo->quote($excerpt),
        $pdo->quote($content),
        $featuredImage ? $pdo->quote($featuredImage) : 'NULL',
        $imageAlt ? $pdo->quote(mb_substr($imageAlt, 0, 199)) : 'NULL',
        $isFeatured,
        $categorySubquery,
        $authorSubquery,
        $pdo->quote($status),
        $publishedAt ? $pdo->quote($publishedAt) : 'NULL'
    );
    if ($oldUrlIsRandomToken) {
        $regeneratedSlugs++;
    }
    $imported++;
}

file_put_contents(OUTPUT_SQL_FILE, implode("\n", $sql) . "\n");

// ---------------- 4. CSV de imagens ----------------
$fh = fopen(OUTPUT_CSV_FILE, 'w');
fwrite($fh, "\xEF\xBB\xBF"); // BOM pra abrir certinho no Excel
foreach ($csvRows as $r) {
    fputcsv($fh, $r, ';');
}
fclose($fh);

echo "Migração concluída.\n";
echo "Matérias importadas: {$imported}\n";
echo "Slugs regenerados a partir do título (a URL antiga era um código aleatório): {$regeneratedSlugs}\n";
echo "Matérias puladas (sem título): {$skipped}\n";
echo "Categorias criadas: " . count($categoryMap) . "\n";
echo "Autores criados: " . count($authorMap) . "\n";
echo "Imagens no relatório: " . (count($csvRows) - 1) . "\n";
echo "Arquivos gerados:\n";
echo "  " . OUTPUT_SQL_FILE . "\n";
echo "  " . OUTPUT_CSV_FILE . "\n";
