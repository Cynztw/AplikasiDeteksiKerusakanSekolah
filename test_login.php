<?php
// Direct database check
require_once 'config/database.php';

try {
    $pdo = new PDO('mysql:host=localhost;dbname=smartfix', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Database connected\n\n";
    
    // Check if admin user exists
    $stmt = $pdo->prepare("SELECT id, name, email, role, password FROM users WHERE email = 'admin@smartfix.local' LIMIT 1");
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        echo "Admin user found:\n";
        echo "- ID: " . $user['id'] . "\n";
        echo "- Name: " . $user['name'] . "\n";
        echo "- Email: " . $user['email'] . "\n";
        echo "- Role: " . $user['role'] . "\n";
        echo "- Password hash: " . substr($user['password'], 0, 20) . "...\n\n";
        
        // Test password verification
        $testPassword = 'admin123';
        $isValid = password_verify($testPassword, $user['password']);
        echo "Password verification for 'admin123': " . ($isValid ? 'VALID' : 'INVALID') . "\n";
    } else {
        echo "Admin user NOT found!\n\n";
        
        // List all users
        echo "All users in database:\n";
        $stmt = $pdo->query("SELECT id, name, email, role FROM users");
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($users as $u) {
            echo "- " . $u['email'] . " (" . $u['role'] . ")\n";
        }
    }
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
}
