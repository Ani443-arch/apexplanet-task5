<?php
session_start();
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Only admins can delete
if ($_SESSION['role'] !== 'admin') {
    die("Access Denied: Only admins can delete posts.");
}

$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("DELETE FROM posts WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: index.php");
exit;
?>
