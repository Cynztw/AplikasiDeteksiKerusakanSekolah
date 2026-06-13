<?php
/**
 * Dashboard Controller
 * SMARTFIX - School Maintenance Reporting System
 */

namespace Controllers;

use Models\Report;
use Models\User;
use Models\Point;
use Utils\Helper;
use Middleware\Auth as AuthMiddleware;

class DashboardController
{
    private $reportModel;
    private $userModel;
    private $pointModel;

    public function __construct()
    {
        $this->reportModel = new Report();
        $this->userModel = new User();
        $this->pointModel = new Point();
    }

    /**
     * Show student dashboard
     */
    public function studentDashboard()
    {
        AuthMiddleware::role('student');

        $user = Helper::getUser();
        $userId = $user['id'];

        $myReports = $this->reportModel->count(['user_id' => $userId]);
        $completedReports = $this->reportModel->count(['user_id' => $userId, 'status' => 'completed']);
        $totalPoints = $this->userModel->getTotalPoints($userId);

        $recentReports = $this->reportModel->getAll(
            ['user_id' => $userId],
            5,
            0
        );

        $leaderboard = $this->userModel->getLeaderboard(10);

        return [
            'view' => 'student/dashboard',
            'title' => 'Dashboard Siswa',
            'myReports' => $myReports,
            'completedReports' => $completedReports,
            'totalPoints' => $totalPoints,
            'recentReports' => $recentReports,
            'leaderboard' => $leaderboard
        ];
    }

    /**
     * Show admin dashboard
     */
    public function adminDashboard()
    {
        AuthMiddleware::role('admin');

        $dashboardData = $this->reportModel->getDashboardData();
        $totalUsers = $this->userModel->count();
        $maintenanceStaff = $this->userModel->count('maintenance');
        $students = $this->userModel->count('student');

        $allReports = $this->reportModel->getAll([], 10, 0);

        return [
            'view' => 'admin/dashboard',
            'title' => 'Dashboard Admin',
            'stats' => $dashboardData['stats'],
            'recentReports' => $dashboardData['recent_reports'],
            'heatmapData' => $dashboardData['heatmap_data'],
            'repeatedDamage' => $dashboardData['repeated_damage'],
            'totalUsers' => $totalUsers,
            'maintenanceStaff' => $maintenanceStaff,
            'students' => $students
        ];
    }

    /**
     * Show leaderboard
     */
    public function leaderboard()
    {
        AuthMiddleware::check();

        $leaderboard = $this->userModel->getLeaderboard(50);

        return [
            'view' => 'student/leaderboard',
            'title' => 'Leaderboard Kontributor',
            'leaderboard' => $leaderboard
        ];
    }
}
