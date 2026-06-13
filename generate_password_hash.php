<?php
// Generate password hash untuk 'admin123'
$password = 'admin123';
$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

echo "Password: " . $password . "\n";
echo "Hash: " . $hash . "\n";

// Update SQL
echo "\nSQL to update admin password:\n";
echo "UPDATE users SET password = '" . $hash . "' WHERE email = 'admin@smartfix.local';\n";
