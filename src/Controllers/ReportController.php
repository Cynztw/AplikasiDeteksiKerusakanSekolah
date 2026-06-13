<?php
/**
 * Report Controller
 * SMARTFIX - School Maintenance Reporting System
 */

namespace Controllers;

use Models\Report;
use Models\Location;
use Models\Category;
use Models\Rating;
use Models\MaintenanceEvidence;
use Utils\Helper;
use Utils\Security;
use Utils\Upload;
use Middleware\Auth as AuthMiddleware;
use Middleware\CSRF;

class ReportController
{
    private $reportModel;
    private $locationModel;
    private $categoryModel;
    private $ratingModel;
    private $evidenceModel;

    public function __construct()
    {
        $this->reportModel = new Report();
        $this->locationModel = new Location();
        $this->categoryModel = new Category();
        $this->ratingModel = new Rating();
        $this->evidenceModel = new MaintenanceEvidence();
    }

    /**
     * Show create report page / Store report
     */
    public function create()
    {
        AuthMiddleware::role('student');

        // Handle POST request (form submission)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CSRF::verify();

            $locationId = (int)($_POST['location_id'] ?? 0);
            $categoryId = (int)($_POST['category_id'] ?? 0);
            $subcategoryId = (int)($_POST['subcategory_id'] ?? 0);
            $title = Security::sanitize($_POST['title'] ?? '');
            $description = Security::sanitize($_POST['description'] ?? '');

            $errors = [];

            if ($locationId === 0) $errors[] = 'Lokasi harus dipilih';
            if ($categoryId === 0) $errors[] = 'Kategori harus dipilih';
            if ($subcategoryId === 0) $errors[] = 'Subkategori harus dipilih';
            if (empty($title)) $errors[] = 'Judul harus diisi';
            if (empty($description)) $errors[] = 'Deskripsi harus diisi';

            if (!empty($errors)) {
                return [
                    'view' => 'student/create-report',
                    'title' => 'Buat Laporan',
                    'errors' => $errors,
                    'locations' => $this->locationModel->getAll(),
                    'categories' => $this->categoryModel->getAll(),
                    'form' => compact('locationId', 'categoryId', 'subcategoryId', 'title', 'description')
                ];
            }

            $photoFile = $_FILES['photo'] ?? null;
            $result = $this->reportModel->create(
                Helper::getUser()['id'],
                $locationId,
                $categoryId,
                $subcategoryId,
                $title,
                $description,
                $photoFile
            );

            if (!$result['success']) {
                return [
                    'view' => 'student/create-report',
                    'title' => 'Buat Laporan',
                    'error' => $result['message'],
                    'locations' => $this->locationModel->getAll(),
                    'categories' => $this->categoryModel->getAll()
                ];
            }

            Helper::redirect('/SMARTFIX/public/index.php?page=my-reports&success=Laporan%20berhasil%20dibuat');
        }

        // Show form (GET request)
        return [
            'view' => 'student/create-report',
            'title' => 'Buat Laporan',
            'locations' => $this->locationModel->getAll(),
            'categories' => $this->categoryModel->getAll()
        ];
    }

    /**
     * Store report
     */
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->create();
        }

        AuthMiddleware::role('student');
        CSRF::verify();

        $locationId = (int)($_POST['location_id'] ?? 0);
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $subcategoryId = (int)($_POST['subcategory_id'] ?? 0);
        $title = Security::sanitize($_POST['title'] ?? '');
        $description = Security::sanitize($_POST['description'] ?? '');

        $errors = [];

        if ($locationId === 0) $errors[] = 'Lokasi harus dipilih';
        if ($categoryId === 0) $errors[] = 'Kategori harus dipilih';
        if ($subcategoryId === 0) $errors[] = 'Subkategori harus dipilih';
        if (empty($title)) $errors[] = 'Judul harus diisi';
        if (empty($description)) $errors[] = 'Deskripsi harus diisi';

        if (!empty($errors)) {
            return [
                'view' => 'student/create-report',
                'title' => 'Buat Laporan',
                'errors' => $errors,
                'locations' => $this->locationModel->getAll(),
                'categories' => $this->categoryModel->getAll(),
                'form' => compact('locationId', 'categoryId', 'subcategoryId', 'title', 'description')
            ];
        }

        $photoFile = $_FILES['photo'] ?? null;
        $result = $this->reportModel->create(
            Helper::getUser()['id'],
            $locationId,
            $categoryId,
            $subcategoryId,
            $title,
            $description,
            $photoFile
        );

        if (!$result['success']) {
            return [
                'view' => 'student/create-report',
                'title' => 'Buat Laporan',
                'error' => $result['message'],
                'locations' => $this->locationModel->getAll(),
                'categories' => $this->categoryModel->getAll()
            ];
        }

        Helper::redirect('/SMARTFIX/public/index.php?page=my-reports&success=Laporan%20berhasil%20dibuat');
    }

    /**
     * Show report detail
     */
    public function show($id)
    {
        AuthMiddleware::check();

        $report = $this->reportModel->getById($id);

        if (!$report) {
            http_response_code(404);
            die('Laporan tidak ditemukan');
        }

        // Check access
        $user = Helper::getUser();
        if ($user['role'] === 'student' && $report['user_id'] != $user['id']) {
            http_response_code(403);
            die('Anda tidak memiliki akses ke laporan ini');
        }

        $evidence = $this->evidenceModel->getByReportId($id);
        $rating = $this->ratingModel->getByReportId($id);

        return [
            'view' => 'student/report-detail',
            'title' => 'Detail Laporan',
            'report' => $report,
            'evidence' => $evidence,
            'rating' => $rating
        ];
    }

    /**
     * Show my reports
     */
    public function myReports()
    {
        AuthMiddleware::role('student');

        $pageNum = (int)($_GET['p'] ?? 1);
        $status = $_GET['status'] ?? '';

        $filters = ['user_id' => Helper::getUser()['id']];
        if (!empty($status)) {
            $filters['status'] = $status;
        }

        $total = $this->reportModel->count($filters);
        $pagination = Helper::paginate($total, $pageNum);

        $reports = $this->reportModel->getAll(
            $filters,
            $pagination['perPage'],
            $pagination['offset']
        );

        return [
            'view' => 'student/my-reports',
            'title' => 'Laporan Saya',
            'reports' => $reports,
            'pagination' => $pagination,
            'currentStatus' => $status
        ];
    }

    /**
     * Get subcategories by category
     */
    public function getSubcategories()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Helper::json(['success' => false], 400);
        }

        CSRF::verify();

        $categoryId = (int)($_POST['category_id'] ?? 0);
        if ($categoryId === 0) {
            Helper::json(['success' => false], 400);
        }

        $subcategories = $this->categoryModel->getSubcategoriesByCategoryId($categoryId);
        Helper::json(['success' => true, 'subcategories' => $subcategories]);
    }

    /**
     * Submit rating
     */
    public function submitRating()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Helper::json(['success' => false], 400);
        }

        AuthMiddleware::check();
        CSRF::verify();

        $reportId = (int)($_POST['report_id'] ?? 0);
        $rating = (int)($_POST['rating'] ?? 0);
        $comment = Security::sanitize($_POST['comment'] ?? '');

        if ($reportId === 0 || $rating < 1 || $rating > 5) {
            Helper::json(['success' => false, 'message' => 'Data tidak valid'], 400);
        }

        $result = $this->ratingModel->create(
            $reportId,
            Helper::getUser()['id'],
            $rating,
            $comment
        );

        if ($result['success']) {
            Helper::json(['success' => true, 'message' => 'Rating berhasil disimpan']);
        } else {
            Helper::json(['success' => false, 'message' => $result['message']], 400);
        }
    }
}
