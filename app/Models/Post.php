<?php

namespace App\Models;

use App\Core\Database;

class Post
{
    /**
     * Posts mais lidos nos últimos $days dias, com base nas visualizações
     * reais registradas em page_views (não é só "mais recentes").
     * @return array<int,array> posts com uma chave extra "view_count"
     */
    public static function mostRead(int $days = 7, int $limit = 5): array
    {
        $stmt = Database::pdo()->prepare(
            "SELECT path, COUNT(*) AS total
             FROM page_views
             WHERE path LIKE '/blog/%' AND created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
             GROUP BY path
             ORDER BY total DESC
             LIMIT " . (int) ($limit * 3) // pega uma folga, pois alguns paths podem não bater com um post publicado
        );
        $stmt->execute([$days]);
        $rows = $stmt->fetchAll();

        $posts = [];
        foreach ($rows as $row) {
            $slug = trim(str_replace('/blog/', '', (string) $row['path']), '/');
            // ignora páginas de categoria/paginação que também começam com /blog/
            if ($slug === '' || strpos($slug, 'categoria') === 0 || strpos($slug, 'pagina') === 0) {
                continue;
            }
            $post = self::findBySlug($slug);
            if ($post && ($post['status'] ?? '') === 'published') {
                $post['view_count'] = (int) $row['total'];
                $posts[] = $post;
            }
            if (count($posts) >= $limit) {
                break;
            }
        }

        // Se a semana ainda não tiver visitas suficientes (site novo), completa com os mais recentes
        if (count($posts) < $limit) {
            $existingIds = array_column($posts, 'id');
            $missing = $limit - count($posts);
            $placeholders = $existingIds ? implode(',', array_fill(0, count($existingIds), '?')) : null;
            $sql = "SELECT * FROM posts WHERE status = 'published' AND (published_at IS NULL OR published_at <= NOW())"
                 . ($placeholders ? " AND id NOT IN ({$placeholders})" : '')
                 . " ORDER BY published_at DESC LIMIT " . (int) $missing;
            $stmt2 = Database::pdo()->prepare($sql);
            $stmt2->execute($existingIds);
            foreach ($stmt2->fetchAll() as $p) {
                $p['view_count'] = 0;
                $posts[] = $p;
            }
        }

        return $posts;
    }

    public static function findBySlug(string $slug): ?array
    {
        $stmt = Database::pdo()->prepare("SELECT * FROM posts WHERE slug = ? AND status = 'published' AND (published_at IS NULL OR published_at <= NOW()) LIMIT 1");
        $stmt->execute([$slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM posts WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function published(int $limit = 0, int $offset = 0): array
    {
        $sql = "SELECT * FROM posts WHERE status = 'published' AND (published_at IS NULL OR published_at <= NOW())
                ORDER BY published_at DESC, created_at DESC, id DESC";
        if ($limit > 0) {
            $sql .= " LIMIT {$limit} OFFSET {$offset}";
        }
        return Database::pdo()->query($sql)->fetchAll();
    }

    /**
     * Só pro TOPO da home (hero/carrossel) — prioriza matérias marcadas
     * como "Destaque" no admin (mais recentes primeiro), e completa o
     * resto com as mais recentes de qualquer jeito, se não tiver destaque
     * suficiente. As listagens normais (blog, categoria) NÃO usam isso —
     * elas são só por data, de propósito (era um bug antes: uma matéria
     * de destaque antiga travava o topo da listagem pra sempre).
     */
    public static function featuredThenLatest(int $limit): array
    {
        $sql = "SELECT * FROM posts WHERE status = 'published' AND (published_at IS NULL OR published_at <= NOW()) AND is_featured = 1
                ORDER BY published_at DESC, created_at DESC, id DESC LIMIT " . (int) $limit;
        $destaques = Database::pdo()->query($sql)->fetchAll();

        if (count($destaques) >= $limit) {
            return $destaques;
        }

        $faltam = $limit - count($destaques);
        $idsUsados = array_column($destaques, 'id');
        $placeholders = $idsUsados ? implode(',', array_fill(0, count($idsUsados), '?')) : null;

        $sqlResto = "SELECT * FROM posts WHERE status = 'published' AND (published_at IS NULL OR published_at <= NOW())"
            . ($placeholders ? " AND id NOT IN ({$placeholders})" : '')
            . " ORDER BY published_at DESC, created_at DESC, id DESC LIMIT " . (int) $faltam;
        $stmt = Database::pdo()->prepare($sqlResto);
        $stmt->execute($idsUsados);

        return array_merge($destaques, $stmt->fetchAll());
    }

    public static function countPublished(): int
    {
        return (int) Database::pdo()->query("SELECT COUNT(*) FROM posts WHERE status = 'published' AND (published_at IS NULL OR published_at <= NOW())")->fetchColumn();
    }

    public static function publishedByTag(int $tagId, int $limit = 0, int $offset = 0): array
    {
        $sql = "SELECT p.* FROM posts p INNER JOIN post_tags pt ON pt.post_id = p.id
                WHERE pt.tag_id = ? AND p.status = 'published' AND (p.published_at IS NULL OR p.published_at <= NOW())
                ORDER BY p.published_at DESC, p.created_at DESC";
        if ($limit > 0) {
            $sql .= " LIMIT {$limit} OFFSET {$offset}";
        }
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute([$tagId]);
        return $stmt->fetchAll();
    }

    public static function search(string $query, int $limit = 0, int $offset = 0): array
    {
        $like = '%' . $query . '%';
        $sql = "SELECT * FROM posts WHERE status = 'published' AND (published_at IS NULL OR published_at <= NOW())
                AND (title LIKE ? OR excerpt LIKE ? OR content LIKE ?)
                ORDER BY published_at DESC, created_at DESC";
        if ($limit > 0) {
            $sql .= " LIMIT {$limit} OFFSET {$offset}";
        }
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute([$like, $like, $like]);
        return $stmt->fetchAll();
    }

    public static function countSearch(string $query): int
    {
        $like = '%' . $query . '%';
        $stmt = Database::pdo()->prepare(
            "SELECT COUNT(*) FROM posts WHERE status = 'published' AND (published_at IS NULL OR published_at <= NOW())
             AND (title LIKE ? OR excerpt LIKE ? OR content LIKE ?)"
        );
        $stmt->execute([$like, $like, $like]);
        return (int) $stmt->fetchColumn();
    }

    public static function publishedByCategory(int $categoryId, int $limit = 0, int $offset = 0): array
    {
        $sql = "SELECT * FROM posts WHERE status = 'published' AND (published_at IS NULL OR published_at <= NOW()) AND category_id = ?
                ORDER BY published_at DESC, created_at DESC, id DESC";
        if ($limit > 0) {
            $sql .= " LIMIT {$limit} OFFSET {$offset}";
        }
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute([$categoryId]);
        return $stmt->fetchAll();
    }

    public static function countPublishedByCategory(int $categoryId): int
    {
        $stmt = Database::pdo()->prepare("SELECT COUNT(*) FROM posts WHERE status = 'published' AND (published_at IS NULL OR published_at <= NOW()) AND category_id = ?");
        $stmt->execute([$categoryId]);
        return (int) $stmt->fetchColumn();
    }

    /** Posts relacionados: mesma categoria primeiro, completa com os mais recentes se faltar */
    public static function related(int $postId, ?int $categoryId, int $limit = 3): array
    {
        $posts = [];

        if ($categoryId) {
            $stmt = Database::pdo()->prepare(
                "SELECT * FROM posts WHERE status = 'published' AND (published_at IS NULL OR published_at <= NOW()) AND category_id = ? AND id != ?
                 ORDER BY published_at DESC LIMIT " . (int) $limit
            );
            $stmt->execute([$categoryId, $postId]);
            $posts = $stmt->fetchAll();
        }

        if (count($posts) < $limit) {
            $missing = $limit - count($posts);
            $excludeIds = array_merge([$postId], array_column($posts, 'id'));
            $placeholders = implode(',', array_fill(0, count($excludeIds), '?'));

            $stmt = Database::pdo()->prepare(
                "SELECT * FROM posts WHERE status = 'published' AND (published_at IS NULL OR published_at <= NOW()) AND id NOT IN ({$placeholders})
                 ORDER BY published_at DESC LIMIT " . (int) $missing
            );
            $stmt->execute($excludeIds);
            $posts = array_merge($posts, $stmt->fetchAll());
        }

        return $posts;
    }

    public static function all(): array
    {
        return Database::pdo()->query('SELECT * FROM posts ORDER BY created_at DESC')->fetchAll();
    }

    public static function paginate(int $page, int $perPage = 10, string $busca = '', string $dataInicio = '', string $dataFim = '', bool $soIa = false): array
    {
        $offset = ($page - 1) * $perPage;
        [$where, $params] = self::filtrosAdmin($busca, $dataInicio, $dataFim, $soIa);

        $sql = "SELECT * FROM posts {$where} ORDER BY created_at DESC LIMIT ? OFFSET ?";
        $stmt = Database::pdo()->prepare($sql);
        $i = 1;
        foreach ($params as $p) {
            $stmt->bindValue($i++, $p);
        }
        $stmt->bindValue($i++, $perPage, \PDO::PARAM_INT);
        $stmt->bindValue($i++, $offset, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function countAll(string $busca = '', string $dataInicio = '', string $dataFim = '', bool $soIa = false): int
    {
        [$where, $params] = self::filtrosAdmin($busca, $dataInicio, $dataFim, $soIa);
        $stmt = Database::pdo()->prepare("SELECT COUNT(*) FROM posts {$where}");
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    /** Monta a cláusula WHERE + parâmetros pro filtro de busca do admin (título ou intervalo de data) */
    private static function filtrosAdmin(string $busca, string $dataInicio, string $dataFim, bool $soIa = false): array
    {
        $condicoes = [];
        $params = [];

        $busca = trim($busca);
        if ($busca !== '') {
            $condicoes[] = '(title LIKE ? OR original_title LIKE ?)';
            $params[] = '%' . $busca . '%';
            $params[] = '%' . $busca . '%';
        }

        // Usa published_at (com fallback pro created_at, pra rascunho sem
        // data de publicação ainda) — é isso que a coluna "Data" da tabela
        // mostra pro usuário, então o filtro precisa bater com o mesmo campo.
        $dataInicio = trim($dataInicio);
        if ($dataInicio !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dataInicio)) {
            $condicoes[] = 'DATE(COALESCE(published_at, created_at)) >= ?';
            $params[] = $dataInicio;
        }

        $dataFim = trim($dataFim);
        if ($dataFim !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dataFim)) {
            $condicoes[] = 'DATE(COALESCE(published_at, created_at)) <= ?';
            $params[] = $dataFim;
        }

        if ($soIa) {
            $condicoes[] = 'original_url IS NOT NULL';
        }

        $where = empty($condicoes) ? '' : 'WHERE ' . implode(' AND ', $condicoes);
        return [$where, $params];
    }

    public static function toggleStatus(int $id): void
    {
        $post = self::find($id);
        if (!$post) {
            return;
        }
        $newStatus = $post['status'] === 'published' ? 'draft' : 'published';
        $publishedAt = $post['published_at'];
        if ($newStatus === 'published' && !$publishedAt) {
            $publishedAt = date('Y-m-d H:i:s');
        }
        $stmt = Database::pdo()->prepare('UPDATE posts SET status = ?, published_at = ? WHERE id = ?');
        $stmt->execute([$newStatus, $publishedAt, $id]);
    }

    public static function toggleFeatured(int $id): void
    {
        $stmt = Database::pdo()->prepare('UPDATE posts SET is_featured = NOT is_featured WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function create(array $data): int
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO posts (slug, title, excerpt, content, featured_image, image_alt, meta_title, meta_description, category_id, author_id, youtube_id, status, published_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $publishedAt = !empty($data['published_at'])
            ? $data['published_at']
            : ($data['status'] === 'published' ? date('Y-m-d H:i:s') : null);
        $stmt->execute([
            $data['slug'], $data['title'], $data['excerpt'] ?? null, $data['content'] ?? null,
            $data['featured_image'] ?? null, $data['image_alt'] ?? null,
            $data['meta_title'] ?? null, $data['meta_description'] ?? null,
            $data['category_id'] ?? null, $data['author_id'] ?? null, $data['youtube_id'] ?? null,
            $data['status'] ?? 'draft', $publishedAt,
        ]);
        return (int) Database::pdo()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $current = self::find($id);
        if (!empty($data['published_at'])) {
            $publishedAt = $data['published_at'];
        } else {
            $publishedAt = $current['published_at'] ?? null;
            if ($data['status'] === 'published' && !$publishedAt) {
                $publishedAt = date('Y-m-d H:i:s');
            }
        }

        $stmt = Database::pdo()->prepare(
            'UPDATE posts SET slug = ?, title = ?, excerpt = ?, content = ?, featured_image = ?, image_alt = ?, meta_title = ?, meta_description = ?, category_id = ?, author_id = ?, youtube_id = ?, status = ?, published_at = ?
             WHERE id = ?'
        );
        $stmt->execute([
            $data['slug'], $data['title'], $data['excerpt'] ?? null, $data['content'] ?? null,
            $data['featured_image'] ?? null, $data['image_alt'] ?? null,
            $data['meta_title'] ?? null, $data['meta_description'] ?? null,
            $data['category_id'] ?? null, $data['author_id'] ?? null, $data['youtube_id'] ?? null,
            $data['status'] ?? 'draft', $publishedAt, $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::pdo()->prepare('DELETE FROM posts WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        if ($ignoreId) {
            $stmt = Database::pdo()->prepare('SELECT id FROM posts WHERE slug = ? AND id != ?');
            $stmt->execute([$slug, $ignoreId]);
        } else {
            $stmt = Database::pdo()->prepare('SELECT id FROM posts WHERE slug = ?');
            $stmt->execute([$slug]);
        }
        return (bool) $stmt->fetch();
    }
}
