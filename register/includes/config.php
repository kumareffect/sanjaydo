<?php
ob_start();

// start session (basic safe config)
session_start([
    'cookie_httponly' => true,
    'use_strict_mode' => true
]);

// timezone (set correctly for you)
date_default_timezone_set('Asia/Kolkata');

// database credentials
define('DBHOST','localhost');
define('DBUSER','root');
define('DBPASS','');
define('DBNAME','sanjaydo');

// application address
define('DIR', 'https://www.kumarproject.in/sanjaydo');
define('SITEEMAIL', 'demo@gmail.com');

try {

    // create PDO connection (improved)
    $db = new PDO(
        "mysql:host=" . DBHOST . ";dbname=" . DBNAME . ";charset=utf8mb4",
        DBUSER,
        DBPASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

} catch (PDOException $e) {

    // log error internally, don't expose
    error_log($e->getMessage());
    die("Database connection failed");
}

// include required files safely
require_once 'classes/user.php';
require_once 'classes/phpmailer/mail.php';

// initialize user class
$user = new User($db);
?>