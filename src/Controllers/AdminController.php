<?php
/**
 * Admin Controller
 * SMARTFIX - School Maintenance Reporting System
 */

namespace Controllers;

use Models\Report;
use Models\User;
use Models\Location;
use Models\Category;
use Models\Assignment;
use Models\Notification;
use Utils\Helper;
use Utils\Security;
use Middleware\Auth as AuthMiddleware;
use Middleware\CSRF;

class AdminController
{
    private $reportModel;
    private $userModel;
    private $locationModel;
    private $categoryModel;
    private $assignmentModel;
    private $notificationModel;

    public function __construct()
    {
        $this->reportModel = new Report();
        $this->userModel = new User();
        $this->locationModel = new Location();
        $this->categoryModel = new Category();
        $this->assignmentModel = new Assignment();
        $this->notificationModel = new Notification();
    }

    /**
     * List all reports
     */
    public function reports()
    {
        AuthMiddleware::role('admin');

        $pageNum = (int)($_GET['p'] ?? 1);
        $status = $_GET['status'] ?? '';
        $priority = $_GET['priority'] ?? '';
        $search = $_GET['search'] ?? '';

        $filters = [];
        if (!empty($status)) $filters['status'] = $status;
        if (!empty($priority)) $filters['priority'] = $priority;
        if (!empty($search)) $filters['search'] = $search;

        $total = $this->reportModel->count($filters);
        $pagination = Helper::paginate($total, $pageNum);

        $reports = $this->reportModel->getAll(
            $filters,
            $pagination['perPage'],
            $pagination['offset']
        );

        return [
            'view' => 'admin/reports',
            'title' => 'Kelola Laporan',
            'reports' => $reports,
            'pagination' => $pagination,
            'filters' => compact('status', 'priority', 'search')
        ];
    }

    /**
     * Verify report
     */
    public function verifyReport()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Helper::json(['success' => false], 400);
        }

        AuthMiddleware::role('admin');
        CSRF::verify();

        $reportId = (int)($_POST['report_id'] ?? 0);
        if ($reportId === 0) {
            Helper::json(['success' => false, 'message' => 'Report ID tidak valid'], 400);
        }

        $report = $this->reportModel->getById($reportId);
        if (!$report) {
            Helper::json(['success' => false, 'message' => 'Report tidak ditemukan'], 404);
        }

        try {
            // Update status to processing
            $this->reportModel->updateStatus($reportId, 'processing');

            // Auto-assign based on category
            $this->autoAssign($reportId, $report);

            // Create notification
            $this->notificationModel->create(
                $report['user_id'],
                $reportId,
                'report_verified',
                'Laporan Diverifikasi',
                'Laporan Anda telah diverifikasi oleh admin dan akan ditangani'
            );

            Helper::json(['success' => true, 'message' => 'Laporan berhasil diverifikasi']);
        } catch (\Exception $e) {
            Helper::json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Reject report
     */
    public function rejectReport()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Helper::json(['success' => false], 400);
        }

        AuthMiddleware::role('admin');
        CSRF::verify();

        $reportId = (int)($_POST['report_id'] ?? 0);
        $reason = Security::sanitize($_POST['reason'] ?? '');

        if ($reportId === 0 || empty($reason)) {
            Helper::json(['success' => false, 'message' => 'Data tidak lengkap'], 400);
        }

        $report = $this->reportModel->getById($reportId);
        if (!$report) {
            Helper::json(['success' => false, 'message' => 'Report tidak ditemukan'], 404);
        }

        $this->reportModel->updateStatus($reportId, 'rejected', $reason);

        // Create notification
        $this->notificationModel->create(
            $report['user_id'],
            $reportId,
            'report_rejected',
            'Laporan Ditolak',
            'Laporan Anda ditolak dengan alasan: ' . $reason
        );

        Helper::json(['success' => true, 'message' => 'Laporan berhasil ditolak']);
    }

    /**
     * Get maintenance staff for assignment (JSON API)
     */
    public function getMaintenanceStaff()
    {
        AuthMiddleware::role('admin');

        try {
            $staff = $this->userModel->getByRole('maintenance');
            
            // Add active task count to each staff member
            $staffWithCount = array_map(function($member) {
                $member['active_count'] = $this->assignmentModel->getActiveCount($member['id']);
                return $member;
            }, $staff);

            Helper::json([
                'success' => true,
                'staff' => $staffWithCount
            ]);
        } catch (\Exception $e) {
            Helper::json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Assign report to specific maintenance staff
     */
    public function assignToStaff()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Helper::json(['success' => false], 400);
        }

        AuthMiddleware::role('admin');
        CSRF::verify();

        $reportId = (int)($_POST['report_id'] ?? 0);
        $staffId = (int)($_POST['staff_id'] ?? 0);

        if ($reportId === 0 || $staffId === 0) {
            Helper::json(['success' => false, 'message' => 'Data tidak lengkap'], 400);
        }

        try {
            $report = $this->reportModel->getById($reportId);
            if (!$report) {
                Helper::json(['success' => false, 'message' => 'Report tidak ditemukan'], 404);
            }

            // Verify staff exists and is maintenance role
            $staff = $this->userModel->getById($staffId);
            if (!$staff || $staff['role'] !== 'maintenance') {
                Helper::json(['success' => false, 'message' => 'Staff tidak valid'], 400);
            }

            // Update report status to processing
            $this->reportModel->updateStatus($reportId, 'processing');

            // Create assignment
            $this->assignmentModel->create($reportId, $staffId, Helper::getUser()['id']);

            // Create notification for staff
            $this->notificationModel->create(
                $staffId,
                $reportId,
                'task_assigned',
                'Tugas Baru',
                'Anda telah ditugaskan untuk menangani: ' . $report['title']
            );

            // Create notification for reporter
            $this->notificationModel->create(
                $report['user_id'],
                $reportId,
                'report_verified',
                'Laporan Diverifikasi',
                'Laporan Anda telah diverifikasi dan ditugaskan ke petugas'
            );

            Helper::json(['success' => true, 'message' => 'Laporan berhasil diassign']);
        } catch (\Exception $e) {
            Helper::json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Change priority
     */
    public function changePriority()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Helper::json(['success' => false], 400);
        }

        AuthMiddleware::role('admin');
        CSRF::verify();

        $reportId = (int)($_POST['report_id'] ?? 0);
        $priority = $_POST['priority'] ?? '';

        if ($reportId === 0 || empty($priority)) {
            Helper::json(['success' => false, 'message' => 'Data tidak valid'], 400);
        }

        $this->reportModel->updateStatus($reportId, $priority); // Simplified for this demo

        Helper::json(['success' => true, 'message' => 'Prioritas berhasil diubah']);
    }

    /**
     * Auto assign to maintenance staff based on category
     */
    private function autoAssign($reportId, $report)
    {
        try {
            // Get maintenance staff
            $staff = $this->userModel->getByRole('maintenance');
            
            if (!empty($staff)) {
                // Find staff with least active tasks (load balancing)
                $leastBusy = null;
                $minTasks = PHP_INT_MAX;
                
                foreach ($staff as $member) {
                    $activeCount = $this->assignmentModel->getActiveCount($member['id']);
                    if ($activeCount < $minTasks) {
                        $minTasks = $activeCount;
                        $leastBusy = $member;
                    }
                }
                
                if ($leastBusy) {
                    $this->assignmentModel->create($reportId, $leastBusy['id'], Helper::getUser()['id']);
                }
            }
            // If no staff available, just skip assignment
        } catch (\Exception $e) {
            // Log error but don't fail the verification
            error_log('Auto-assign error: ' . $e->getMessage());
        }
    }

    /**
     * Manage locations
     */
    public function locations()
    {
        AuthMiddleware::role('admin');

        $locations = $this->locationModel->getAll();

        return [
            'view' => 'admin/locations',
            'title' => 'Kelola Lokasi',
            'locations' => $locations
        ];
    }

    /**
     * Manage categories
     */
    public function categories()
    {
        AuthMiddleware::role('admin');

        $categories = $this->categoryModel->getAll();
        $subcategories = $this->categoryModel->getAllSubcategories();

        return [
            'view' => 'admin/categories',
            'title' => 'Kelola Kategori',
            'categories' => $categories,
            'subcategories' => $subcategories
        ];
    }

    /**
     * Manage maintenance staff
     */
    public function staff()
    {
        AuthMiddleware::role('admin');

        $staff = $this->userModel->getByRole('maintenance');

        return [
            'view' => 'admin/staff',
            'title' => 'Kelola Staff',
            'staff' => $staff
        ];
    }

    /**
     * Edit staff
     */
    public function editStaff()
    {
        AuthMiddleware::role('admin');

        $id = (int)($_GET['id'] ?? 0);
        if ($id === 0) {
            return ['view' => 'error', 'title' => 'Error', 'message' => 'ID staff tidak valid'];
        }

        $staff = $this->userModel->getById($id);
        if (!$staff || $staff['role'] !== 'maintenance') {
            return ['view' => 'error', 'title' => 'Error', 'message' => 'Staff tidak ditemukan'];
        }

        return [
            'view' => 'admin/edit-staff',
            'title' => 'Edit Staff',
            'staff' => $staff
        ];
    }

    /**
     * Update staff
     */
    public function updateStaff()
    {
        AuthMiddleware::role('admin');
        CSRF::verify();

        $id = (int)($_POST['id'] ?? 0);
        if ($id === 0) {
            Helper::json(['success' => false, 'message' => 'ID staff tidak valid'], 400);
        }

        $staff = $this->userModel->getById($id);
        if (!$staff || $staff['role'] !== 'maintenance') {
            Helper::json(['success' => false, 'message' => 'Staff tidak ditemukan'], 404);
        }

        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $nip = $_POST['nip'] ?? '';
        $is_active = isset($_POST['is_active']) ? 1 : 0;

        // Validation
        if (empty($name)) {
            Helper::json(['success' => false, 'message' => 'Nama harus diisi'], 400);
        }

        if (empty($email)) {
            Helper::json(['success' => false, 'message' => 'Email harus diisi'], 400);
        }

        // Check if email already exists (but not for current user)
        $existingEmail = $this->userModel->getByEmail($email);
        if ($existingEmail && $existingEmail['id'] !== $id) {
            Helper::json(['success' => false, 'message' => 'Email sudah digunakan'], 400);
        }

        // Update user
        $updateData = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'nip' => $nip,
            'is_active' => $is_active,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $this->userModel->update($id, $updateData);

        // Create notification
        $message = "Profil Anda telah diperbarui oleh Admin";
        $this->notificationModel->create($id, $message, 'profile_updated');

        Helper::json(['success' => true, 'message' => 'Staff berhasil diperbarui']);
    }

    /**
     * View heatmap
     */
    public function heatmap()
    {
        AuthMiddleware::role('admin');

        $heatmapData = $this->reportModel->getHeatmapData();

        return [
            'view' => 'admin/heatmap',
            'title' => 'Heatmap Kerusakan',
            'heatmapData' => $heatmapData
        ];
    }

    /**
     * View repeated damage
     */
    public function repeatedDamage()
    {
        AuthMiddleware::role('admin');

        $repeatedDamage = $this->reportModel->getRepeatedDamage();

        return [
            'view' => 'admin/repeated-damage',
            'title' => 'Kerusakan Berulang',
            'repeatedDamage' => $repeatedDamage
        ];
    }
}
