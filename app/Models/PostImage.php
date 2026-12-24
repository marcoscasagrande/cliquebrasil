<?php

namespace App\Models;

use App\Core\Database;

/** Galeria de fotos de um post, além da imagem de capa */
class PostImage
{
    public static function forPost(int $postId): array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM post_images WHERE post_id = ? ORDER BY sort_order ASC, id ASC');
        $stmt->execute([$postId]);
        return $stmt->fetchAll();
    }

    public static function create(int $postId, string $image, ?string $alt = null, int $sortOrder = 0): int
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO post_images (post_id, image, image_alt, sort_order) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$postId, $image, $alt, $sortOrder]);
        return (int) Database::pdo()->lastInsertId();
    }

    public static function delete(int $id): void
    {
        $stmt = Database::pdo()->prepare('DELETE FROM post_images WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function countForPost(int $postId): int
    {
        $stmt = Database::pdo()->prepare('SELECT COUNT(*) FROM post_images WHERE post_id = ?');
        $stmt->execute([$postId]);
        return (int) $stmt->fetchColumn();
    }
}
