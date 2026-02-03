<?php
include_once '../config/db.php';
include_once '../includes/functions.php';

check_login();

if (!is_admin()) {
    die("Access denied.");
}

$stmt = $conn->prepare("DELETE FROM Assessment_books WHERE id = ?");
$stmt->bind_param("i", $_GET['id']);
$stmt->execute();

header("Location: dashboard.php");
?>