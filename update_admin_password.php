<?php
// Update admin password in database
require_once 'config/database.php';

try {
    $pdo = new PDO('mysql:host=localhost;dbname=smartfix', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $newHash = '$2y$12$JblJODiUuAN8u6Sn5eg50uadeJAY7/fXDSPcaZD5NNInDKek7Hw22';
    
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = 'admin@smartfix.local'");
    $stmt->execute([$newHash]);
    
    echo "Admin password updated successfully\n";
    echo "Email: admin@smartfix.local\n";
    echo "Password: admin123\n";
    
    // Verify
    $stmt = $pdo->prepare("SELECT email, password FROM users WHERE email = 'admin@smartfix.local'");
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $isValid = password_verify('admin123', $user['password']);
    echo "Verification: " . ($isValid ? 'VALID' : 'INVALID') . "\n";
    
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
