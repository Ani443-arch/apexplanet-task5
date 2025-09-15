<?php
$dsn = "mysql:host=localhost;dbname=blog;charset=utf8mb4";
$username = "root";   // default in XAMPP
$password = "";       // default in XAMPP

try {
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
