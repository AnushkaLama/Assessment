<?php
session_start();

function e($s)
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function generate_csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($t)
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $t);
}

function check_login()
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}

function is_admin()
{
    return (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
}

function book_exists($conn, $title, $author)
{
    $stmt = $conn->prepare("SELECT id FROM Assessment_books WHERE LOWER(title) = LOWER(?) AND LOWER(author) = LOWER(?)");
    $stmt->bind_param("ss", $title, $author);
    $stmt->execute();
    return $stmt->get_result()->num_rows > 0;
}
?>