<?php
/**
 * Maintenance Controller
 * SMARTFIX - School Maintenance Reporting System
 */

namespace Controllers;

use Models\Assignment;
use Models\Report;
use Models\MaintenanceEvidence;
use Models\Notification;
use Utils\Helper;
use Utils\Security;
use Utils\Upload;
use Middleware\Auth as AuthMiddleware;
use Middleware\CSRF;

class MaintenanceController
{
    private $assignmentModel;
    private $reportModel;
    private $evidenceModel;
    private $notificationModel;

    public function __construct()
    {
        $this->assignmentModel = new Assignment();
        $this->reportModel = new Report();
        $this->evidenceModel = new MaintenanceEvidence();
        $this->notificationModel = new Notification();
    }

    /**
     * Show dashboard
     */
    public function dashboard()
    {
        AuthMiddleware::role('maintenance');

        $userId = Helper::getUser()['id'];
        $activeCount = $this->assignmentModel->getActiveCount($userId);
        $assignments = $this->assignmentModel->getByUserId($userId);

        return [
            'view' => 'maintenance/dashboard',
            'title' => 'Dashboard Petugas',
            'activeCount' => $activeCount,
            'assignments' => $assignments
        ];
    }

    /**
     * Show task detail
     */
    public function taskDetail($id)
    {
        AuthMiddleware::role('maintenance');

        $report = $this->reportModel->getById($id);

        if (!$report) {
            http_response_code(404);
            die('Task tidak ditemukan');
        }

        $evidence = $this->evidenceModel->getByReportId($id);

        return [
            'view' => 'maintenance/task-detail',
            'title' => 'Detail Task',
            'report' => $report,
            'evidence' => $evidence
        ];
    }

    /**
     * Start repair
     */
    public function startRepair()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Helper::json(['success' => false], 400);
        }

        AuthMiddleware::role('maintenance');
        CSRF::verify();

        $reportId = (int)($_POST['report_id'] ?? 0);

        if ($reportId === 0) {
            Helper::json(['success' => false, 'message' => 'Report ID tidak valid'], 400);
        }

        $report = $this->reportModel->getById($reportId);

        if (!$report) {
            Helper::json(['success' => false, 'message' => 'Report tidak ditemukan'], 404);
        }

        $this->reportModel->updateStatus($reportId, 'in_repair');

        // Create evidence record
        $this->evidenceModel->create($reportId, Helper::getUser()['id']);

        // Create notification
        $this->notificationModel->create(
            $report['user_id'],
            $reportId,
            'repair_started',
            'Perbaikan Dimulai',
            'Perbaikan fasilitas Anda telah dimulai'
        );

        Helper::json(['success' => true, 'message' => 'Perbaikan dimulai']);
    }

    /**
     * Upload photo before
     */
    public function uploadPhotoBefore()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Helper::json(['success' => false], 400);
        }

        AuthMiddleware::role('maintenance');

        $reportId = (int)($_POST['report_id'] ?? 0);
        $file = $_FILES['photo'] ?? null;

        if ($reportId === 0 || !$file) {
            Helper::json(['success' => false, 'message' => 'Data tidak lengkap'], 400);
        }

        $upload = Upload::saveFile($file, 'evidence/');

        if (!$upload['success']) {
            Helper::json(['success' => false, 'message' => $upload['message']], 400);
        }

        $this->evidenceModel->updatePhotoBefore($reportId, $upload['filename']);

        Helper::json(['success' => true, 'filename' => $upload['filename'], 'url' => $upload['url']]);
    }

    /**
     * Upload photo after
     */
    public function uploadPhotoAfter()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Helper::json(['success' => false], 400);
        }

        AuthMiddleware::role('maintenance');

        $reportId = (int)($_POST['report_id'] ?? 0);
        $file = $_FILES['photo'] ?? null;
        $notes = Security::sanitize($_POST['notes'] ?? '');

        if ($reportId === 0 || !$file) {
            Helper::json(['success' => false, 'message' => 'Data tidak lengkap'], 400);
        }

        $upload = Upload::saveFile($file, 'evidence/');

        if (!$upload['success']) {
            Helper::json(['success' => false, 'message' => $upload['message']], 400);
        }

        $this->evidenceModel->updatePhotoAfter($reportId, $upload['filename'], $notes);

        Helper::json(['success' => true, 'filename' => $upload['filename'], 'url' => $upload['url']]);
    }

    /**
     * Complete task
     */
    public function completeTask()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Helper::json(['success' => false], 400);
        }

        AuthMiddleware::role('maintenance');
        CSRF::verify();

        $reportId = (int)($_POST['report_id'] ?? 0);

        if ($reportId === 0) {
            Helper::json(['success' => false, 'message' => 'Report ID tidak valid'], 400);
        }

        $report = $this->reportModel->getById($reportId);

        if (!$report) {
            Helper::json(['success' => false, 'message' => 'Report tidak ditemukan'], 404);
        }

        $this->reportModel->updateStatus($reportId, 'completed');

        // Create notification
        $this->notificationModel->create(
            $report['user_id'],
            $reportId,
            'repair_completed',
            'Perbaikan Selesai',
            'Perbaikan fasilitas Anda telah selesai. Silahkan berikan rating'
        );

        Helper::json(['success' => true, 'message' => 'Task berhasil diselesaikan']);
    }

    /**
     * Get assignments for polling (AJAX)
     */
    public function getAssignmentsAPI()
    {
        AuthMiddleware::role('maintenance');

        $userId = Helper::getUser()['id'];
        $assignments = $this->assignmentModel->getByUserId($userId);
        $activeCount = $this->assignmentModel->getActiveCount($userId);

        Helper::json([
            'success' => true,
            'activeCount' => $activeCount,
            'totalCount' => count($assignments),
            'assignments' => $assignments
        ]);
    }
}
