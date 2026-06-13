<?php
/**
 * SMARTFIX - Router & Dispatcher
 * School Maintenance Reporting System
 */

// Define base path (temporary, will be overridden by constants.php)
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(dirname(__FILE__)));
}

// Load configuration
require_once BASE_PATH . '/config/config.php';

// Autoloader
spl_autoload_register(function ($class) {
    $prefix = 'Controllers\\';
    if (strpos($class, $prefix) === 0) {
        $file = BASE_PATH . '/src/Controllers/' . substr($class, strlen($prefix)) . '.php';
        if (file_exists($file)) {
            require $file;
        }
    }
    
    $prefix = 'Models\\';
    if (strpos($class, $prefix) === 0) {
        $file = BASE_PATH . '/src/Models/' . substr($class, strlen($prefix)) . '.php';
        if (file_exists($file)) {
            require $file;
        }
    }
    
    $prefix = 'Middleware\\';
    if (strpos($class, $prefix) === 0) {
        $file = BASE_PATH . '/src/Middleware/' . substr($class, strlen($prefix)) . '.php';
        if (file_exists($file)) {
            require $file;
        }
    }
    
    $prefix = 'Utils\\';
    if (strpos($class, $prefix) === 0) {
        $file = BASE_PATH . '/src/Utils/' . substr($class, strlen($prefix)) . '.php';
        if (file_exists($file)) {
            require $file;
        }
    }
});

use Controllers\AuthController;
use Controllers\ReportController;
use Controllers\DashboardController;
use Controllers\AdminController;
use Controllers\MaintenanceController;
use Utils\Helper;

// Get page & action from URL
$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? '';
$title = '';
$data = [];

// Routing
try {
    switch ($page) {
        // ===== AUTH =====
        case 'login':
            $controller = new AuthController();
            $data = $controller->login();
            break;
        
        case 'register':
            $controller = new AuthController();
            $data = $controller->register();
            break;
        
        case 'logout':
            (new AuthController())->logout();
            break;
        
        case 'change-password':
            $controller = new AuthController();
            $data = $controller->changePassword();
            break;
        
        // ===== STUDENT DASHBOARD =====
        case 'dashboard':
            $controller = new DashboardController();
            $data = $controller->studentDashboard();
            break;
        
        // ===== REPORTS =====
        case 'create-report':
            $controller = new ReportController();
            $data = $controller->create();
            break;
        
        case 'my-reports':
            $controller = new ReportController();
            $data = $controller->myReports();
            break;
        
        case 'report-detail':
            $id = (int)($_GET['id'] ?? 0);
            $controller = new ReportController();
            $data = $controller->show($id);
            break;
        
        case 'leaderboard':
            $controller = new DashboardController();
            $data = $controller->leaderboard();
            break;
        
        // ===== ADMIN DASHBOARD =====
        case 'admin-dashboard':
            $controller = new DashboardController();
            $data = $controller->adminDashboard();
            break;
        
        case 'admin-reports':
            $controller = new AdminController();
            $data = $controller->reports();
            break;
        
        case 'admin-locations':
            $controller = new AdminController();
            $data = $controller->locations();
            break;
        
        case 'admin-categories':
            $controller = new AdminController();
            $data = $controller->categories();
            break;
        
        case 'admin-staff':
            $controller = new AdminController();
            $data = $controller->staff();
            break;
        
        case 'admin-edit-staff':
            $controller = new AdminController();
            $data = $controller->editStaff();
            break;
        
        case 'admin-heatmap':
            $controller = new AdminController();
            $data = $controller->heatmap();
            break;
        
        case 'admin-repeated':
            $controller = new AdminController();
            $data = $controller->repeatedDamage();
            break;
        
        // ===== MAINTENANCE DASHBOARD =====
        case 'maintenance-dashboard':
            $controller = new MaintenanceController();
            $data = $controller->dashboard();
            break;
        
        case 'maintenance-task':
            $id = (int)($_GET['id'] ?? 0);
            $controller = new MaintenanceController();
            $data = $controller->taskDetail($id);
            break;

        case 'maintenance-assignments-api':
            $controller = new MaintenanceController();
            $controller->getAssignmentsAPI();
            exit;
        
        case 'maintenance-tasks':
            $controller = new MaintenanceController();
            $data = $controller->dashboard();
            break;
        
        // ===== API ACTIONS =====
        case 'get-subcategories':
            (new ReportController())->getSubcategories();
            break;
        
        case 'submit-rating':
            (new ReportController())->submitRating();
            break;
        
        case 'start-repair':
            (new MaintenanceController())->startRepair();
            break;
        
        case 'complete-task':
            (new MaintenanceController())->completeTask();
            break;
        
        case 'verify-report':
            (new AdminController())->verifyReport();
            break;
        
        case 'reject-report':
            (new AdminController())->rejectReport();
            break;
        
        case 'update-staff':
            (new AdminController())->updateStaff();
            break;
        
        case 'get-maintenance-staff':
            (new AdminController())->getMaintenanceStaff();
            break;
        
        case 'assign-to-staff':
            (new AdminController())->assignToStaff();
            break;
        
        // ===== HOME / DEFAULT =====
        default:
            // If user is logged in, redirect to dashboard
            if (Helper::isAuthenticated()) {
                $user = Helper::getUser();
                if ($user['role'] === 'admin') {
                    Helper::redirect('/SMARTFIX/public/index.php?page=admin-dashboard');
                } elseif ($user['role'] === 'maintenance') {
                    Helper::redirect('/SMARTFIX/public/index.php?page=maintenance-dashboard');
                } else {
                    Helper::redirect('/SMARTFIX/public/index.php?page=dashboard');
                }
            } else {
                Helper::redirect('/SMARTFIX/public/index.php?page=login');
            }
    }
    
    // Extract data for view
    if (is_array($data)) {
        extract($data);
    }
    
    // Load view
    if (isset($view)) {
        include BASE_PATH . '/views/layouts/header.php';
        include BASE_PATH . '/views/' . $view . '.php';
        include BASE_PATH . '/views/layouts/footer.php';
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo '<h1>Error</h1>';
    echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
    if (APP_DEBUG) {
        echo '<pre>' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
    }
}
