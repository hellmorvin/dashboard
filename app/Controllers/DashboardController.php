<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Statistic;
use App\Models\Activity;

class DashboardController extends Controller
{
    public function index()
    {
        if (!Session::has('user')) { $this->redirect('/auth/login'); return; }

        $statistic = new Statistic();
        $activity = new Activity();

        $this->render('dashboard/index', [
            'title' => 'CRM Dashboard',
            'stats' => $statistic->getDashboardStats(),
            'activities' => $activity->getRecent(8),
            'userStats' => $statistic->getUserStats(),
            'chartData' => $statistic->getChartData(14),
            'activityChartData' => $statistic->getActivityChartData(7),
            'topUsers' => $statistic->getTopUsers(5),
            'recentUsers' => $statistic->getRecentUsers(5),
            'hourlyActivity' => $statistic->getHourlyActivity(),
            'systemHealth' => [
                'php' => PHP_VERSION,
                'time' => date('Y-m-d H:i:s'),
                'memory' => round(memory_get_usage(true) / 1024 / 1024, 1) . ' MB',
                'db' => 'OK',
                'server' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
                'timezone' => date_default_timezone_get(),
            ],
        ]);
    }

    public function apiStats()
    {
        if (!Session::has('user')) { $this->json(['error' => 'Unauthorized'], 401); return; }
        $statistic = new Statistic();
        $this->json([
            'stats' => $statistic->getDashboardStats(),
            'chart' => $statistic->getChartData(14),
            'activity_chart' => $statistic->getActivityChartData(7),
        ]);
    }

    public function apiActivities()
    {
        if (!Session::has('user')) { $this->json(['error' => 'Unauthorized'], 401); return; }
        $this->json(['activities' => (new Activity())->getRecent(20)]);
    }
}
