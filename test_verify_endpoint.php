<?php
// Test verify-report endpoint directly
session_name('SMARTFIX_SESSION');
session_start();

require_once 'config/config.php';

// Simulate admin session
$_SESSION['user_id'] = 2; // Assuming admin user ID is 2
$_SESSION['role'] = 'admin';

// Test data
$_POST['report_id'] = 1;
$_POST['csrf_token'] = 'test'; // Dummy token for now

// Include the controller
require_once 'src/Controllers/AdminController.php';

use Controllers\AdminController;

try {
    $controller = new AdminController();
    // This would normally be called by index.php
    // For testing, we'll examine what happens
    echo "Session user: " . json_encode($_SESSION) . "\n";
    echo "POST data: " . json_encode($_POST) . "\n";
    echo "Request method: " . $_SERVER['REQUEST_METHOD'] . "\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
}
