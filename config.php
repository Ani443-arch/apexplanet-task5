<?php
$host = "localhost";
$user = "root";   // change if different
$pass = "";       // change if different
$db   = "blog";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Force prepared statement emulation off for safety
$conn->set_charset("utf8mb4");
?>
