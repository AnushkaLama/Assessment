<?php
include_once '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $u = $_POST['username'];
    $p = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM Assessment_users WHERE username = ?");
    $stmt->bind_param("s", $u);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();

    if ($res && password_verify($p, $res['password'])) {
        $_SESSION['user_id'] = $res['id'];
        $_SESSION['username'] = $res['username'];
        $_SESSION['role'] = $res['role'];
        header("Location: dashboard.php");
        exit();
    } else {
        $err = "Invalid credentials.";
    }
}
?>

<div class="card" style="max-width: 400px; margin: auto;">
    <h2>Login 🌸</h2>
    <?php if (isset($err)) : ?>
        <p style="color:red;"><?= $err ?></p>
    <?php endif; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" class="btn-add">Login</button>
    </form>
    <p style="text-align:center;">New user? <a href="signup.php" class="form-link">Register here</a></p>
</div>

<?php include_once '../includes/footer.php'; ?>