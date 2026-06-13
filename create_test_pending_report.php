<?php
/**
 * Create test pending report for assignment testing
 */
require_once 'config/config.php';
require_once 'src/Utils/Helper.php';
require_once 'src/Models/Report.php';
require_once 'src/Models/User.php';
require_once 'src/Utils/Database.php';

$reportModel = new \Models\Report();
$userModel = new \Models\User();

// Get a student user
$students = $userModel->getByRole('student');
if (empty($students)) {
    die(json_encode(['success' => false, 'message' => 'No student found']));
}
$student = $students[0];

// Create test report
$reportId = $reportModel->create(
    $student['id'],      // userId
    1,                    // locationId
    1,                    // categoryId
    1,                    // subcategoryId
    'Test Report - Assignment Testing',  // title
    'This is a test report for testing the assignment system'  // description
);

if ($reportId) {
    echo json_encode([
        'success' => true,
        'message' => 'Test report created successfully',
        'report_id' => $reportId,
        'student_id' => $student['id'],
        'student_name' => $student['name']
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to create test report'
    ]);
}
?>
