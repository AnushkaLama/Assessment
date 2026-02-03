<?php
include_once '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $u = $_POST['username'];
    $e = $_POST['email'];
    $p = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if (!str_ends_with($e, '@herald.com.np')) {
        $err = "Must use @herald.com.np email! ❌";
    } else {
        $stmt = $conn->prepare("INSERT INTO Assessment_users (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $u, $e, $p);

        if ($stmt->execute()) {
            header("Location: login.php");
            exit();
        } else {
            $err = "Username or Email taken.";
        }
    }
}
?>

<div class="card" style="max-width: 400px; margin: auto;">
    <h2>Sign Up 🎀</h2>
    <?php if (isset($err)) : ?>
        <p style="color:red;"><?= $err ?></p>
    <?php endif; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email (@herald.com.np)" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" class="btn-add">Register</button>
    </form>
    <p style="text-align:center;">Already have an account? <a href="login.php" class="form-link">Login here</a></p>
</div>

<?php include_once '../includes/footer.php'; ?>