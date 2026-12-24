<?php

namespace App\Models;

use App\Core\Database;

class Page
{
    public static function findBySlug(string $slug): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM pages WHERE slug = ? LIMIT 1');
        $stmt->execute([$slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM pages WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /** Páginas fixas do sistema: index, empresa, contato */
    public static function systemPages(): array
    {
        $stmt = Database::pdo()->query("SELECT * FROM pages WHERE is_system = 1 ORDER BY FIELD(slug,'index','empresa','contato')");
        return $stmt->fetchAll();
    }

    /** Páginas criadas livremente pelo admin */
    public static function customPages(bool $onlyPublished = false): array
    {
        $sql = 'SELECT * FROM pages WHERE is_system = 0';
        if ($onlyPublished) {
            $sql .= " AND status = 'published'";
        }
        $sql .= ' ORDER BY created_at DESC';
        return Database::pdo()->query($sql)->fetchAll();
    }

    public static function updateSystemPage(int $id, array $data): void
    {
        $stmt = Database::pdo()->prepare(
            'UPDATE pages SET title = ?, subtitle = ?, content = ?, hero_image = ?, image_alt = ?, meta_title = ?, meta_description = ? WHERE id = ? AND is_system = 1'
        );
        $stmt->execute([
            $data['title'], $data['subtitle'], $data['content'], $data['hero_image'],
            $data['image_alt'] ?? null, $data['meta_title'] ?? null, $data['meta_description'] ?? null, $id,
        ]);
    }

    public static function create(array $data): int
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO pages (slug, title, subtitle, content, hero_image, image_alt, meta_title, meta_description, is_system, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0, ?)'
        );
        $stmt->execute([
            $data['slug'], $data['title'], $data['subtitle'] ?? null,
            $data['content'] ?? null, $data['hero_image'] ?? null, $data['image_alt'] ?? null,
            $data['meta_title'] ?? null, $data['meta_description'] ?? null, $data['status'] ?? 'draft',
        ]);
        return (int) Database::pdo()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::pdo()->prepare(
            'UPDATE pages SET slug = ?, title = ?, subtitle = ?, content = ?, hero_image = ?, image_alt = ?, meta_title = ?, meta_description = ?, status = ?
             WHERE id = ? AND is_system = 0'
        );
        $stmt->execute([
            $data['slug'], $data['title'], $data['subtitle'] ?? null,
            $data['content'] ?? null, $data['hero_image'] ?? null, $data['image_alt'] ?? null,
            $data['meta_title'] ?? null, $data['meta_description'] ?? null, $data['status'] ?? 'draft', $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::pdo()->prepare('DELETE FROM pages WHERE id = ? AND is_system = 0');
        $stmt->execute([$id]);
    }

    public static function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        if ($ignoreId) {
            $stmt = Database::pdo()->prepare('SELECT id FROM pages WHERE slug = ? AND id != ?');
            $stmt->execute([$slug, $ignoreId]);
        } else {
            $stmt = Database::pdo()->prepare('SELECT id FROM pages WHERE slug = ?');
            $stmt->execute([$slug]);
        }
        return (bool) $stmt->fetch();
    }
}
