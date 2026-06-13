<?php
/**
 * Main Configuration
 * SMARTFIX - School Maintenance Reporting System
 */

// Load environment
require_once __DIR__ . '/constants.php';
require_once __DIR__ . '/database.php';

// Set timezone
date_default_timezone_set('Asia/Jakarta');

// Enable error reporting for development
if (APP_DEBUG) {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
}

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}

// Global Variables for Views
global $CATEGORIES, $SUBCATEGORIES, $LOCATIONS, $PRIORITY_RULES;
