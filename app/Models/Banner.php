<?php

namespace App\Models;

use App\Core\Database;

class Banner
{
    /** Zonas válidas de anúncio/banner no site */
    public const ZONES = [
        'hero'       => 'Topo rotativo da home (hero)',
        'header_top' => 'Faixa fixa do cabeçalho (recomendado 1110x180px)',
        'in_content' => 'No meio do conteúdo (recomendado 970x180px)',
        'sidebar'    => 'Lateral / rodapé (recomendado 330x305px)',
    ];

    /** Banners ativos da zona "hero" (o carrossel rotativo da home) */
    public static function active(): array
    {
        return self::forZone('hero');
    }

    /** @return array<int,array> banners ativos de uma zona específica */
    public static function forZone(string $zone): array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT * FROM banners WHERE is_active = 1 AND zone = ? ORDER BY sort_order ASC, id ASC'
        );
        $stmt->execute([$zone]);
        return $stmt->fetchAll();
    }

    public static function all(): array
    {
        return Database::pdo()->query('SELECT * FROM banners ORDER BY sort_order ASC, id ASC')->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT * FROM banners WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO banners (image, title, subtitle, link_url, zone, is_active, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['image'], $data['title'] ?? null, $data['subtitle'] ?? null,
            $data['link_url'] ?? null, $data['zone'] ?? 'hero',
            $data['is_active'] ?? 1, $data['sort_order'] ?? 0,
        ]);
        return (int) Database::pdo()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::pdo()->prepare(
            'UPDATE banners SET image = ?, title = ?, subtitle = ?, link_url = ?, zone = ?, sort_order = ? WHERE id = ?'
        );
        $stmt->execute([
            $data['image'], $data['title'] ?? null, $data['subtitle'] ?? null,
            $data['link_url'] ?? null, $data['zone'] ?? 'hero', $data['sort_order'] ?? 0, $id,
        ]);
    }

    public static function toggleActive(int $id): void
    {
        $stmt = Database::pdo()->prepare('UPDATE banners SET is_active = NOT is_active WHERE id = ?');
        $stmt->execute([$id]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::pdo()->prepare('DELETE FROM banners WHERE id = ?');
        $stmt->execute([$id]);
    }
}
