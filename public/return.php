<?php
include_once '../includes/header.php';
check_login();

$msg = "";
$book_id = $_GET['book_id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $book_id = $_POST['book_id'];
    $email = $_POST['student_email'];

    // Verify if this student has this book borrowed
    $stmt = $conn->prepare("SELECT id FROM Assessment_borrows WHERE book_id = ? AND student_email = ? AND status = 'borrowed'");
    $stmt->bind_param("is", $book_id, $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $borrow_id = $res->fetch_assoc()['id'];
        $updateSql = "UPDATE Assessment_borrows 
                     SET status = 'returned', returned_at = CURRENT_TIMESTAMP 
                     WHERE id = ?";
        $update = $conn->prepare($updateSql);
        $update->bind_param("i", $borrow_id);

        if ($update->execute()) {
            $msg = "<div class='alert success'>Book returned successfully! Thank you.</div>";
            $book_id = 0; // Success
        } else {
            $msg = "<div class='alert error'>Error: " . $conn->error . "</div>";
        }
    } else {
        $msg = "<div class='alert error'>No active borrow found for this book and email combination.</div>";
    }
}

// Get book title for display
$title = "Select Book";
if ($book_id > 0) {
    $res = $conn->query("SELECT title FROM Assessment_books WHERE id = $book_id");
    if ($b = $res->fetch_assoc()) {
        $title = $b['title'];
    }
}
?>

<div class="card">
    <h2>Return a Book 📚</h2>
    <?= $msg ?>
    <form method="POST">
        <input type="hidden" name="book_id" value="<?= $book_id ?>">

        <label>Book Title</label>
        <input type="text" value="<?= e($title) ?>" disabled>

        <label>Verify Your Email</label>
        <input type="email" name="student_email" required placeholder="Enter the email used to borrow this book">

        <button type="submit" class="btn-edit">Confirm Return</button>
        <a href="dashboard.php" class="btn-delete" style="text-decoration:none">Cancel</a>
    </form>
</div>

<?php include_once '../includes/footer.php'; ?>
