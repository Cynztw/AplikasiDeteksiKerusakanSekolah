<?php
$db = new PDO('mysql:host=localhost;dbname=smartfix;charset=utf8mb4', 'root', '');
$result = $db->query('SELECT COUNT(*) as count FROM reports');
$row = $result->fetch(PDO::FETCH_ASSOC);
echo "Total reports: " . $row['count'] . "\n";

$result = $db->query('SELECT id, report_number, title, status, user_id, created_at FROM reports ORDER BY created_at DESC LIMIT 5');
$rows = $result->fetchAll(PDO::FETCH_ASSOC);
echo "Recent reports:\n";
foreach($rows as $row) {
  echo "- #" . $row['id'] . " (" . $row['report_number'] . ") " . $row['title'] . " [" . $row['status'] . "] user_id: " . $row['user_id'] . "\n";
}
