<?php
// Update these if needed
$DB_HOST = '127.0.0.1';
$DB_PORT = '3306'; // if you changed XAMPP MySQL to 3307, set '3307' here
$DB_NAME = 'healthfit';
$DB_USER = 'root';
$DB_PASS = ''; // XAMPP default is empty

try {
  $dsn = "mysql:host=$DB_HOST;port=$DB_PORT;dbname=$DB_NAME;charset=utf8mb4";
  $pdo = new PDO($dsn, $DB_USER, $DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
} catch (Exception $e) {
  http_response_code(500);
  echo "DB connection failed.";
  exit;
}

session_start();
