<?php
// config.php - PDO connection
$host = '127.0.0.1';
$db   = 'vaasmart';
$user = 'root';      // XAMPP default
$pass = '';          // XAMPP default (empty)
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
  PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
  $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
  // In dev show error; in prod log and show friendly message
  die('Database connection failed: ' . $e->getMessage());
}
