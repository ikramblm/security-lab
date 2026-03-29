<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'security_lab');
define('DB_USER', 'root');
define('DB_PASS', ''); // Change in prod

define('VULNERABLE_MODE', true); // true=attacks work, false=protected
define('MAX_LOGIN_ATTEMPTS', 3);
define('BLOCK_SECONDS', 300); // 5 min
define('RATE_FILE', __DIR__ . '/../data/rate_limits.json');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die('DB Connection failed: ' . $e->getMessage());
}

if (!is_dir(__DIR__ . '/../data')) mkdir(__DIR__ . '/../data', 0755, true);
?>