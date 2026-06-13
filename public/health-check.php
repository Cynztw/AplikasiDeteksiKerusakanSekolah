<?php
/**
 * SMARTFIX - System Health Check
 * Cek konfigurasi dan dependencies
 */

if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(dirname(__FILE__)));
}

echo "<!DOCTYPE html>
<html>
<head>
    <title>SMARTFIX - System Health Check</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; margin-bottom: 2rem; }
        .check { display: flex; justify-content: space-between; padding: 1rem; border-bottom: 1px solid #eee; }
        .check-name { font-weight: 600; }
        .check-status { padding: 0.25rem 1rem; border-radius: 4px; font-weight: 600; }
        .ok { background: #d4edda; color: #155724; }
        .warning { background: #fff3cd; color: #856404; }
        .error { background: #f8d7da; color: #721c24; }
        .section { margin-top: 2rem; }
        .section-title { font-size: 1.25rem; font-weight: 600; color: #333; margin-bottom: 1rem; }
        code { background: #f5f5f5; padding: 0.25rem 0.5rem; border-radius: 3px; font-family: monospace; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🔧 SMARTFIX - System Health Check</h1>";

// PHP Version
echo "<div class='section'>
    <div class='section-title'>PHP Configuration</div>";

$php_ok = version_compare(PHP_VERSION, '7.4.0', '>=');
echo "<div class='check'>
    <span class='check-name'>PHP Version</span>
    <span class='check-status " . ($php_ok ? 'ok' : 'error') . "'>" . PHP_VERSION . "</span>
</div>";

// Extensions
$extensions = ['pdo', 'pdo_mysql', 'pdo_pgsql', 'curl', 'json', 'mbstring', 'gd'];
foreach ($extensions as $ext) {
    $loaded = extension_loaded($ext);
    echo "<div class='check'>
        <span class='check-name'>Extension: $ext</span>
        <span class='check-status " . ($loaded ? 'ok' : 'error') . "'>" . ($loaded ? '✓ Loaded' : '✗ Not loaded') . "</span>
    </div>";
}

echo "</div>";

// File Structure
echo "<div class='section'>
    <div class='section-title'>File Structure</div>";

$dirs = [
    'config' => BASE_PATH . '/config',
    'src' => BASE_PATH . '/src',
    'public' => BASE_PATH . '/public',
    'views' => BASE_PATH . '/views',
    'database' => BASE_PATH . '/database',
    'public/uploads' => BASE_PATH . '/public/uploads',
];

foreach ($dirs as $name => $path) {
    $exists = is_dir($path);
    echo "<div class='check'>
        <span class='check-name'>Directory: <code>$name/</code></span>
        <span class='check-status " . ($exists ? 'ok' : 'error') . "'>" . ($exists ? '✓ Found' : '✗ Missing') . "</span>
    </div>";
}

echo "</div>";

// Config Files
echo "<div class='section'>
    <div class='section-title'>Configuration Files</div>";

$configs = [
    'config/config.php' => BASE_PATH . '/config/config.php',
    'config/database.php' => BASE_PATH . '/config/database.php',
    'config/constants.php' => BASE_PATH . '/config/constants.php',
];

foreach ($configs as $name => $path) {
    $exists = file_exists($path);
    echo "<div class='check'>
        <span class='check-name'>File: <code>$name</code></span>
        <span class='check-status " . ($exists ? 'ok' : 'error') . "'>" . ($exists ? '✓ Found' : '✗ Missing') . "</span>
    </div>";
}

echo "</div>";

// Database Connection
echo "<div class='section'>
    <div class='section-title'>Database Connection</div>";

if (file_exists(BASE_PATH . '/config/database.php')) {
    include BASE_PATH . '/config/database.php';
    
    if (isset($config)) {
        $driver = $config['driver'] ?? 'unknown';
        
        try {
            // Try connecting
            if ($driver === 'mysql') {
                $dsn = "mysql:host=" . ($config['mysql']['host'] ?? 'localhost') . ";dbname=" . ($config['mysql']['database'] ?? 'test');
                $user = $config['mysql']['username'] ?? 'root';
                $pass = $config['mysql']['password'] ?? '';
            } else {
                $dsn = "pgsql:host=" . ($config['pgsql']['host'] ?? 'localhost') . ";dbname=" . ($config['pgsql']['database'] ?? 'test');
                $user = $config['pgsql']['username'] ?? 'postgres';
                $pass = $config['pgsql']['password'] ?? '';
            }
            
            $pdo = new PDO($dsn, $user, $pass);
            $connected = true;
            $msg = "✓ Connected (" . strtoupper($driver) . ")";
            $status = 'ok';
        } catch (Exception $e) {
            $connected = false;
            $msg = "✗ Connection failed";
            $status = 'error';
        }
    } else {
        $msg = "✗ Config not found";
        $status = 'error';
    }
} else {
    $msg = "✗ Database config missing";
    $status = 'error';
}

echo "<div class='check'>
    <span class='check-name'>Database</span>
    <span class='check-status $status'>$msg</span>
</div>";

echo "</div>";

// Permissions
echo "<div class='section'>
    <div class='section-title'>File Permissions</div>";

$dirs_perm = [
    'public/uploads' => BASE_PATH . '/public/uploads',
    'public/uploads/reports' => BASE_PATH . '/public/uploads/reports',
    'public/uploads/evidence' => BASE_PATH . '/public/uploads/evidence',
];

foreach ($dirs_perm as $name => $path) {
    if (is_dir($path)) {
        $writable = is_writable($path);
        $status = $writable ? 'ok' : 'warning';
        $msg = $writable ? '✓ Writable' : '⚠ Not writable';
    } else {
        $status = 'error';
        $msg = '✗ Directory not found';
    }
    
    echo "<div class='check'>
        <span class='check-name'>Directory: <code>$name/</code></span>
        <span class='check-status $status'>$msg</span>
    </div>";
}

echo "</div>";

echo "</div>
</body>
</html>";
?>
