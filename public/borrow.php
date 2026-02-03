<?php
include_once '../includes/header.php';
check_login();

$msg = "";
$book_id = $_GET['book_id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $book_id = $_POST['book_id'];
    $name = $_POST['student_name'];
    $email = $_POST['student_email'];

    // Check if student is registered
    $stmt = $conn->prepare("SELECT id FROM Assessment_users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    if ($stmt->get_result()->num_rows === 0) {
        $msg = "<div class='alert error'>Error: This email is not registered. Only registered users can borrow books.</div>";
    } else {
        // Check if student already has a borrowed book
        $stmt = $conn->prepare("SELECT id FROM Assessment_borrows WHERE student_email = ? AND status = 'borrowed'");
        $stmt->bind_param("s", $email);
        $stmt->execute();

        if ($stmt->get_result()->num_rows > 0) {
            $msg = "<div class='alert error'>You already have an active borrow. Please return it first.</div>";
        } else {
            // Check if book is already borrowed
            $stmt = $conn->prepare("SELECT id FROM Assessment_borrows WHERE book_id = ? AND status = 'borrowed'");
            $stmt->bind_param("i", $book_id);
            $stmt->execute();

            if ($stmt->get_result()->num_rows > 0) {
                $msg = "<div class='alert error'>This book is already borrowed by someone else.</div>";
            } else {
                // Proceed with borrow
                $stmt = $conn->prepare("INSERT INTO Assessment_borrows (book_id, student_name, student_email) VALUES (?, ?, ?)");
                $stmt->bind_param("iss", $book_id, $name, $email);

                if ($stmt->execute()) {
                    $msg = "<div class='alert success'>Book borrowed successfully!</div>";
                    $book_id = 0; // Reset after success
                } else {
                    $msg = "<div class='alert error'>Error: " . $conn->error . "</div>";
                }
            }
        }
    }
}
?>

<div class="card">
    <h2>Borrow a Book 📖</h2>
    <?= $msg ?>
    <form method="POST">
        <label>Select Book</label>
        <select name="book_id" required>
            <option value="">-- Select Book --</option>
            <?php
            // Only show books that are not currently borrowed
            $sql = "SELECT id, title 
                    FROM Assessment_books 
                    WHERE id NOT IN (SELECT book_id FROM Assessment_borrows WHERE status = 'borrowed') 
                    ORDER BY title ASC";
            $res = $conn->query($sql);

            while ($b = $res->fetch_assoc()) {
                $selected = ($b['id'] == $book_id) ? "selected" : "";
                echo "<option value='{$b['id']}' $selected>" . e($b['title']) . "</option>";
            }
            ?>
        </select>

        <label>Student Name</label>
        <input type="text" name="student_name" required placeholder="Enter student username">

        <label>Student Email</label>
        <input type="email" name="student_email" required placeholder="Enter student email">

        <button type="submit" class="btn-edit">Confirm Borrow</button>
        <a href="dashboard.php" class="btn-delete" style="text-decoration:none">Cancel</a>
    </form>
</div>

<?php include_once '../includes/footer.php'; ?>
