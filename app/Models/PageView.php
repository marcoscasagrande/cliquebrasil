<?php

namespace App\Models;

use App\Core\Database;

class PageView
{
    public static function record(string $path, string $visitorId): void
    {
        $stmt = Database::pdo()->prepare('INSERT INTO page_views (path, visitor_id) VALUES (?, ?)');
        $stmt->execute([$path, $visitorId]);
    }

    public static function totalSince(string $since): int
    {
        $stmt = Database::pdo()->prepare('SELECT COUNT(*) FROM page_views WHERE created_at >= ?');
        $stmt->execute([$since]);
        return (int) $stmt->fetchColumn();
    }

    public static function countForPath(string $path): int
    {
        $stmt = Database::pdo()->prepare('SELECT COUNT(*) FROM page_views WHERE path = ?');
        $stmt->execute([$path]);
        return (int) $stmt->fetchColumn();
    }

    public static function uniqueVisitorsSince(string $since): int
    {
        $stmt = Database::pdo()->prepare('SELECT COUNT(DISTINCT visitor_id) FROM page_views WHERE created_at >= ?');
        $stmt->execute([$since]);
        return (int) $stmt->fetchColumn();
    }

    /** Visitantes com pelo menos uma visita nos últimos $minutes minutos */
    public static function liveVisitors(int $minutes = 5): int
    {
        $stmt = Database::pdo()->prepare(
            'SELECT COUNT(DISTINCT visitor_id) FROM page_views WHERE created_at >= DATE_SUB(NOW(), INTERVAL ? MINUTE)'
        );
        $stmt->execute([$minutes]);
        return (int) $stmt->fetchColumn();
    }

    /** @return array<int,array{label:string,count:int}> */
    public static function seriesByHourToday(): array
    {
        $stmt = Database::pdo()->query(
            "SELECT DATE_FORMAT(created_at, '%H:00') AS label, COUNT(*) AS total
             FROM page_views
             WHERE created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
             GROUP BY label"
        );
        $rows = $stmt->fetchAll(\PDO::FETCH_KEY_PAIR);

        $series = [];
        for ($h = 23; $h >= 0; $h--) {
            $label = date('H:00', strtotime("-{$h} hours"));
            $series[] = ['label' => $label, 'count' => (int) ($rows[$label] ?? 0)];
        }
        return $series;
    }

    /** @return array<int,array{label:string,count:int}> */
    public static function seriesByDay(int $days): array
    {
        $stmt = Database::pdo()->prepare(
            "SELECT DATE(created_at) AS label, COUNT(*) AS total
             FROM page_views
             WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL ? DAY)
             GROUP BY label"
        );
        $stmt->execute([$days - 1]);
        $rows = $stmt->fetchAll(\PDO::FETCH_KEY_PAIR);

        $series = [];
        for ($d = $days - 1; $d >= 0; $d--) {
            $date = date('Y-m-d', strtotime("-{$d} days"));
            $series[] = ['label' => date('d/m', strtotime($date)), 'count' => (int) ($rows[$date] ?? 0)];
        }
        return $series;
    }

    /** @return array<int,array{label:string,count:int}> */
    public static function seriesByMonth(int $months): array
    {
        $stmt = Database::pdo()->prepare(
            "SELECT DATE_FORMAT(created_at, '%Y-%m') AS label, COUNT(*) AS total
             FROM page_views
             WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL ? MONTH)
             GROUP BY label"
        );
        $stmt->execute([$months - 1]);
        $rows = $stmt->fetchAll(\PDO::FETCH_KEY_PAIR);

        $mesesPt = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];

        $series = [];
        for ($m = $months - 1; $m >= 0; $m--) {
            $ts = strtotime(date('Y-m-01', strtotime("-{$m} months")));
            $key = date('Y-m', $ts);
            $label = $mesesPt[(int) date('n', $ts) - 1] . '/' . date('y', $ts);
            $series[] = ['label' => $label, 'count' => (int) ($rows[$key] ?? 0)];
        }
        return $series;
    }

    /** @return array<int,array{path:string,total:int}> */
    public static function topPaths(string $since, int $limit = 8): array
    {
        $stmt = Database::pdo()->prepare(
            "SELECT path, COUNT(*) AS total FROM page_views
             WHERE created_at >= ?
             GROUP BY path ORDER BY total DESC LIMIT " . (int) $limit
        );
        $stmt->execute([$since]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
