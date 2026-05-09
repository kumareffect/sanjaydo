<?php
ob_start();

// better session config (safe + simple)
session_start([
    'cookie_httponly' => true,
    'use_strict_mode' => true
]);

// timezone
date_default_timezone_set('Asia/Kolkata');

// DB config
define('DB_HOST', 'localhost');
define('DB_USER', 'root');   // change later
define('DB_PASS', '');       // change later
define('DB_NAME', 'sanjaydo');

try {
    $db = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    // log internally, don't expose
    error_log($e->getMessage());
    die("Database connection failed");
}
?>