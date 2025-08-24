<?php
// config.php
declare(strict_types=1);

session_start();

// Set your local timezone (Bangladesh)
date_default_timezone_set('Asia/Dhaka');

$dbHost = 'localhost';
$dbName = 'ack2_db';
$dbUser = 'ack2_db';
$dbPass = 'ack2_dback2_db';

$dsn = "mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4";
$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES => false,
];

try {
  $pdo = new PDO($dsn, $dbUser, $dbPass, $options);
} catch (PDOException $e) {
  http_response_code(500);
  echo "Database connection failed.";
  exit;
}

// Helper: HTML escape
function e(string $s): string {
  return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
