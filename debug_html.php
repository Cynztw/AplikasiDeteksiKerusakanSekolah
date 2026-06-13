<?php
/**
 * Debug HTML Structure
 */
require_once 'config/config.php';

// Count how many times header/footer are included
$_GET['page'] = 'dashboard';
session_start();

// Simulate logged-in user
$_SESSION['user'] = [
    'id' => 1,
    'name' => 'Test User',
    'email' => 'test@test.com',
    'role' => 'student'
];

// Check file structure
echo "<!-- DEBUG INFO -->\n";
echo "<!-- Header file: " . file_exists(BASE_PATH . '/views/layouts/header.php') . " -->\n";
echo "<!-- Footer file: " . file_exists(BASE_PATH . '/views/layouts/footer.php') . " -->\n";

// Count tags
$header_content = file_get_contents(BASE_PATH . '/views/layouts/header.php');
$footer_content = file_get_contents(BASE_PATH . '/views/layouts/footer.php');

echo "<!-- Header nav count: " . substr_count($header_content, '<nav') . " -->\n";
echo "<!-- Header footer count: " . substr_count($header_content, '<footer') . " -->\n";
echo "<!-- Footer tag count: " . substr_count($footer_content, '<footer') . " -->\n";
echo "<!-- Footer nav count: " . substr_count($footer_content, '<nav') . " -->\n";
?>
