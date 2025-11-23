<?php
$host = "127.0.0.1"; // or "localhost"
$db   = "bookstore"; // your database name
$user = "root";      // default XAMPP username
$pass = "";          // default XAMPP password (empty)
$charset = "utf8mb4";

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
