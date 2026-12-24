<?php

namespace App\Models;

use App\Core\Database;

class Category
{
    public static function all(): array
    {
        return Database::pdo()->query('SELECT * FROM categories ORDER BY name ASC')->fetchAll();
    }

    /**
     * Categorias ordenadas pela mais "ativa" primeiro — ou seja, a que
     * tem o post publicado mais recente. Categorias sem nenhum post
     * ficam por último, em ordem alfabética. Usado nos filtros de
     * categoria (menu, listagem do blog) pra mostrar as mais relevantes
     * antes, em vez de tudo em ordem alfabética misturado.
     */
    public static function mostActive(): array
    {
        return Database::pdo()->query(
            "SELECT c.*, MAX(p.published_at) AS last_post_at
             FROM categories c
             LEFT JOIN posts p ON p.category_id = c.id AND p.status = 'published'
             GROUP BY c.id
             ORDER BY (MAX(p.published_at) IS NULL) ASC, MAX(p.published_at) DESC, c.name ASC"
        )->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM categories WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findBySlug(string $slug): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM categories WHERE slug = ? LIMIT 1');
        $stmt->execute([$slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        if ($ignoreId) {
            $stmt = Database::pdo()->prepare('SELECT id FROM categories WHERE slug = ? AND id != ?');
            $stmt->execute([$slug, $ignoreId]);
        } else {
            $stmt = Database::pdo()->prepare('SELECT id FROM categories WHERE slug = ?');
            $stmt->execute([$slug]);
        }
        return (bool) $stmt->fetch();
    }

    public static function create(string $name, string $slug): int
    {
        $stmt = Database::pdo()->prepare('INSERT INTO categories (name, slug) VALUES (?, ?)');
        $stmt->execute([$name, $slug]);
        return (int) Database::pdo()->lastInsertId();
    }

    public static function delete(int $id): void
    {
        // posts dessa categoria voltam a ficar sem categoria, não são apagados
        $stmt = Database::pdo()->prepare('UPDATE posts SET category_id = NULL WHERE category_id = ?');
        $stmt->execute([$id]);

        $stmt = Database::pdo()->prepare('DELETE FROM categories WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function postCount(int $id): int
    {
        $stmt = Database::pdo()->prepare('SELECT COUNT(*) FROM posts WHERE category_id = ?');
        $stmt->execute([$id]);
        return (int) $stmt->fetchColumn();
    }
}
