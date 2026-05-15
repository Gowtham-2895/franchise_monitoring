<?php
// Franchise Monitor — Configuration
error_reporting(E_ALL); // change to error_reporting(0) in production
ini_set('display_errors', 1);

define('DB_HOST', 'localhost');
define('DB_NAME', 'franchise_db');
define('DB_USER', 'root');
define('DB_PASS', '');

define('APP_NAME', 'Franchise Monitor');
define('BASE_URL', '/franchis');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . htmlspecialchars($e->getMessage()));
}

function formatINR($n) {
    if ($n === null) return '₹0';
    if ($n >= 10000000) return '₹' . number_format($n / 10000000, 2) . 'Cr';
    if ($n >= 100000) return '₹' . number_format($n / 100000, 2) . 'L';
    return '₹' . number_format($n, 0, '.', ',');
}

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
