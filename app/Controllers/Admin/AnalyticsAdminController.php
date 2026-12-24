<?php

namespace App\Controllers\Admin;

use App\Core\AdminController;
use App\Models\PageView;

class AnalyticsAdminController extends AdminController
{
    protected string $section = 'visitas';

    public function index(): void
    {
        $todayStart = date('Y-m-d 00:00:00');
        $weekStart = date('Y-m-d 00:00:00', strtotime('-6 days'));

        $this->view('analytics/index', [
            'viewsToday'     => PageView::totalSince($todayStart),
            'visitorsToday'  => PageView::uniqueVisitorsSince($todayStart),
            'viewsWeek'      => PageView::totalSince($weekStart),
            'liveVisitors'   => PageView::liveVisitors(),
            'topPaths'       => PageView::topPaths($weekStart, 8),
        ]);
    }

    /** Endpoint JSON — dados do gráfico conforme o período escolhido */
    public function data(): void
    {
        header('Content-Type: application/json; charset=UTF-8');

        $range = $_GET['range'] ?? 'week';

        switch ($range) {
            case 'day':
                $series = PageView::seriesByHourToday();
                break;
            case 'month':
                $series = PageView::seriesByDay(30);
                break;
            case 'year':
                $series = PageView::seriesByMonth(12);
                break;
            case 'week':
            default:
                $series = PageView::seriesByDay(7);
                break;
        }

        echo json_encode([
            'labels' => array_column($series, 'label'),
            'data'   => array_column($series, 'count'),
        ]);
    }

    /** Endpoint JSON — usado pelo JS para atualizar o contador "ao vivo" periodicamente */
    public function live(): void
    {
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['live' => PageView::liveVisitors()]);
    }
}
