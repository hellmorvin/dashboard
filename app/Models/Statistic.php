<?php

namespace App\Models;

use App\Core\Model;

class Statistic extends Model
{
    public function getDashboardStats()
    {
        $totalUsers = (int)$this->db->fetchColumn("SELECT COUNT(*) FROM users");
        $activeUsers = (int)$this->db->fetchColumn("SELECT COUNT(*) FROM users WHERE status='active'");
        $newToday = (int)$this->db->fetchColumn("SELECT COUNT(*) FROM users WHERE DATE(created_at)=CURDATE()");
        $newWeek = (int)$this->db->fetchColumn("SELECT COUNT(*) FROM users WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)");
        $totalLogins = (int)$this->db->fetchColumn("SELECT COALESCE(SUM(login_count),0) FROM users");
        $blockedUsers = (int)$this->db->fetchColumn("SELECT COUNT(*) FROM users WHERE status='blocked'");
        $totalActivities = (int)$this->db->fetchColumn("SELECT COUNT(*) FROM activities");
        $activitiesToday = (int)$this->db->fetchColumn("SELECT COUNT(*) FROM activities WHERE DATE(created_at)=CURDATE()");

        // Growth percentages
        $yesterdayUsers = (int)$this->db->fetchColumn("SELECT COUNT(*) FROM users WHERE DATE(created_at)=DATE_SUB(CURDATE(), INTERVAL 1 DAY)");
        $lastWeekUsers = (int)$this->db->fetchColumn("SELECT COUNT(*) FROM users WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 14 DAY) AND created_at < DATE_SUB(CURDATE(), INTERVAL 7 DAY)");

        return [
            'total_users' => $totalUsers,
            'active_users' => $activeUsers,
            'new_users_today' => $newToday,
            'new_users_week' => $newWeek,
            'total_logins' => $totalLogins,
            'blocked_users' => $blockedUsers,
            'total_activities' => $totalActivities,
            'activities_today' => $activitiesToday,
            'growth_today' => $yesterdayUsers > 0 ? round(($newToday - $yesterdayUsers) / $yesterdayUsers * 100, 1) : ($newToday > 0 ? 100 : 0),
            'growth_week' => $lastWeekUsers > 0 ? round(($newWeek - $lastWeekUsers) / $lastWeekUsers * 100, 1) : ($newWeek > 0 ? 100 : 0),
            'active_percentage' => $totalUsers > 0 ? round($activeUsers / $totalUsers * 100, 1) : 0,
        ];
    }

    public function getUserStats()
    {
        $rows = $this->db->fetchAll("SELECT role, COUNT(*) as cnt FROM users GROUP BY role");
        $names = ['admin' => 'Админы', 'moderator' => 'Модераторы', 'user' => 'Пользователи'];
        $result = [];
        foreach ($rows as $row) {
            $result[] = ['label' => $names[$row['role']] ?? $row['role'], 'value' => (int)$row['cnt']];
        }
        return $result;
    }

    public function getChartData($days)
    {
        $rows = $this->db->fetchAll(
            "SELECT DATE(created_at) as d, COUNT(*) as c FROM users WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL ? DAY) GROUP BY DATE(created_at) ORDER BY d ASC",
            [(int)$days]
        );

        $labels = [];
        $values = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $labels[] = date('d.m', strtotime($date));
            $found = false;
            foreach ($rows as $row) {
                if ($row['d'] === $date) {
                    $values[] = (int)$row['c'];
                    $found = true;
                    break;
                }
            }
            if (!$found) $values[] = 0;
        }

        return ['labels' => $labels, 'values' => $values];
    }

    public function getActivityChartData($days = 7)
    {
        $rows = $this->db->fetchAll(
            "SELECT DATE(created_at) as d, COUNT(*) as c FROM activities WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL ? DAY) GROUP BY DATE(created_at) ORDER BY d ASC",
            [(int)$days]
        );

        $labels = [];
        $values = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $labels[] = date('d.m', strtotime($date));
            $found = false;
            foreach ($rows as $row) {
                if ($row['d'] === $date) {
                    $values[] = (int)$row['c'];
                    $found = true;
                    break;
                }
            }
            if (!$found) $values[] = 0;
        }

        return ['labels' => $labels, 'values' => $values];
    }

    public function getTopUsers($limit)
    {
        return $this->db->fetchAll(
            "SELECT name, email, login_count, role, last_login FROM users WHERE status='active' ORDER BY login_count DESC LIMIT ?",
            [(int)$limit]
        );
    }

    public function getRecentUsers($limit)
    {
        return $this->db->fetchAll(
            "SELECT name, email, role, status, created_at FROM users ORDER BY created_at DESC LIMIT ?",
            [(int)$limit]
        );
    }

    public function getHourlyActivity()
    {
        $rows = $this->db->fetchAll(
            "SELECT HOUR(created_at) as h, COUNT(*) as c FROM activities WHERE DATE(created_at)=CURDATE() GROUP BY HOUR(created_at) ORDER BY h ASC"
        );
        $labels = [];
        $values = [];
        for ($i = 0; $i < 24; $i++) {
            $labels[] = sprintf('%02d:00', $i);
            $found = false;
            foreach ($rows as $row) {
                if ((int)$row['h'] === $i) {
                    $values[] = (int)$row['c'];
                    $found = true;
                    break;
                }
            }
            if (!$found) $values[] = 0;
        }
        return ['labels' => $labels, 'values' => $values];
    }
}
