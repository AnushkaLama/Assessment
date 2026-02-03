<?php
include_once '../includes/header.php';
check_login();

if (!is_admin()) {
    die("Denied");
}

$id = $_GET['id'] ?? 0;
$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $genre = $_POST['genre'];
    $year = $_POST['year'];

    $stmt = $conn->prepare("UPDATE Assessment_books SET title = ?, author = ?, genre = ?, publish_year = ? WHERE id = ?");
    $stmt->bind_param("sssii", $title, $author, $genre, $year, $id);

    if ($stmt->execute()) {
        $msg = "<div class='alert success'>Book updated successfully!</div>";
    } else {
        $msg = "<div class='alert error'>Error: " . $conn->error . "</div>";
    }
}

$stmt = $conn->prepare("SELECT * FROM Assessment_books WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();

if (!$book) {
    die("Book not found.");
}
?>

<div class="card">
    <h2>Edit Book Details 📝</h2>
    <?= $msg ?>
    <form method="POST">
        <label>Title</label>
        <input type="text" name="title" value="<?= e($book['title']) ?>" required>

        <label>Author</label>
        <input type="text" name="author" value="<?= e($book['author']) ?>" required>

        <label>Genre</label>
        <input type="text" name="genre" value="<?= e($book['genre']) ?>" required>

        <label>Publish Year</label>
        <input type="number" name="year" value="<?= e($book['publish_year']) ?>" required>

        <button type="submit" class="btn-edit">Update Book</button>
        <a href="dashboard.php" class="btn-delete" style="text-decoration:none">Cancel</a>
    </form>
</div>

<?php include_once '../includes/footer.php'; ?>
