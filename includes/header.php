<?php include_once '../config/db.php'; include_once 'functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Herald Library - A modern, sakura-themed library management system for managing books, borrows, and requests.">
    <title>Herald Library</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&family=Outfit:wght@400;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<nav>
    <div style="font-size: 1.5em;">🌸 Herald Library</div>
    <div>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php">Library</a>
            <?php if(is_admin()): ?>
                <a href="borrows.php">Borrowing</a>
                <a href="add.php">Add Book</a>
                <a href="view_requests.php">Requests</a>
            <?php else: ?>
                <a href="request_book.php">Request</a>
            <?php endif; ?>
            <div class="user-menu">
                <div class="user-btn">
                    👤 <?= e($_SESSION['username']) ?> ▾
                </div>
                <div class="dropdown-content">
                    <a href="change_password.php">Change Password</a>
                    <hr>
                    <a href="logout.php">Logout</a>
                </div>
            </div>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="signup.php">Sign Up</a>
        <?php endif; ?>
    </div>
</nav>
<div class="container">