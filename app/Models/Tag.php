<?php

namespace App\Models;

use App\Core\Database;

class Tag
{
    public static function all(): array
    {
        return Database::pdo()->query('SELECT * FROM tags ORDER BY name ASC')->fetchAll();
    }

    public static function findBySlug(string $slug): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM tags WHERE slug = ? LIMIT 1');
        $stmt->execute([$slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findOrCreateByName(string $name): array
    {
        $name = trim($name);
        $slug = self::slugify($name);

        $stmt = Database::pdo()->prepare('SELECT * FROM tags WHERE slug = ? LIMIT 1');
        $stmt->execute([$slug]);
        $row = $stmt->fetch();
        if ($row) {
            return $row;
        }

        $stmt = Database::pdo()->prepare('INSERT INTO tags (name, slug) VALUES (?, ?)');
        $stmt->execute([$name, $slug]);
        $id = (int) Database::pdo()->lastInsertId();

        return ['id' => $id, 'name' => $name, 'slug' => $slug];
    }

    /** Recebe "praia, verão, receita" e retorna/cria as tags, sincronizando com o post */
    public static function syncForPost(int $postId, string $commaSeparated): void
    {
        $pdo = Database::pdo();
        $pdo->prepare('DELETE FROM post_tags WHERE post_id = ?')->execute([$postId]);

        $names = array_filter(array_map('trim', explode(',', $commaSeparated)));
        foreach ($names as $name) {
            if ($name === '') {
                continue;
            }
            $tag = self::findOrCreateByName($name);
            $stmt = $pdo->prepare('INSERT IGNORE INTO post_tags (post_id, tag_id) VALUES (?, ?)');
            $stmt->execute([$postId, $tag['id']]);
        }
    }

    public static function forPost(int $postId): array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT t.* FROM tags t INNER JOIN post_tags pt ON pt.tag_id = t.id WHERE pt.post_id = ? ORDER BY t.name ASC'
        );
        $stmt->execute([$postId]);
        return $stmt->fetchAll();
    }

    public static function namesForPost(int $postId): string
    {
        $tags = self::forPost($postId);
        return implode(', ', array_column($tags, 'name'));
    }

    public static function postCount(int $tagId): int
    {
        $stmt = Database::pdo()->prepare(
            "SELECT COUNT(*) FROM post_tags pt INNER JOIN posts p ON p.id = pt.post_id
             WHERE pt.tag_id = ? AND p.status = 'published' AND (p.published_at IS NULL OR p.published_at <= NOW())"
        );
        $stmt->execute([$tagId]);
        return (int) $stmt->fetchColumn();
    }

    private static function slugify(string $text): string
    {
        $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text) ?: $text;
        return strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $text), '-')) ?: 'tag';
    }
}
