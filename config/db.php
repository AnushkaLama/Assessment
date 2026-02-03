<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "student_library_db";

$conn = new mysqli($host, $user, $pass);

// Create database if not exists
$conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
$conn->select_db($dbname);

// User table
$conn->query("CREATE TABLE IF NOT EXISTS Assessment_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user'
)");

// Books table
$conn->query("CREATE TABLE IF NOT EXISTS Assessment_books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(100) NOT NULL,
    genre VARCHAR(50),
    publish_year INT
)");

// User Requests table
$conn->query("CREATE TABLE IF NOT EXISTS Assessment_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    requested_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// Borrows History table
$conn->query("CREATE TABLE IF NOT EXISTS Assessment_borrows (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    student_name VARCHAR(255) NOT NULL,
    student_email VARCHAR(255) NOT NULL,
    status ENUM('borrowed', 'returned') DEFAULT 'borrowed',
    borrowed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    returned_at TIMESTAMP NULL DEFAULT NULL,
    FOREIGN KEY (book_id) REFERENCES Assessment_books(id) ON DELETE CASCADE
)");

// Ensure returned_at column exists for existing tables
$colCheck = $conn->query("SHOW COLUMNS FROM Assessment_borrows LIKE 'returned_at'");
if ($colCheck->num_rows == 0) {
    $conn->query("ALTER TABLE Assessment_borrows ADD COLUMN returned_at TIMESTAMP NULL DEFAULT NULL AFTER borrowed_at");
}

// Create default admin if missing
$checkAdmin = $conn->query("SELECT id FROM Assessment_users WHERE username = 'admin'");
if ($checkAdmin->num_rows == 0) {
    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO Assessment_users (username, email, password, role) VALUES ('admin', 'admin@herald.com.np', '$hash', 'admin')");
}
?>
