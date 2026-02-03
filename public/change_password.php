<?php
include_once '../includes/header.php';
check_login();

$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_pass = $_POST['current_password'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    if ($new_pass !== $confirm_pass) {
        $msg = "<div class='alert error'>New passwords do not match.</div>";
    } else {
        $user_id = $_SESSION['user_id'];
        $stmt = $conn->prepare("SELECT password FROM Assessment_users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();

        if (password_verify($current_pass, $res['password'])) {
            $hashed_pass = password_hash($new_pass, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE Assessment_users SET password = ? WHERE id = ?");
            $update->bind_param("si", $hashed_pass, $user_id);
            if ($update->execute()) {
                $msg = "<div class='alert success'>Password updated successfully!</div>";
            } else {
                $msg = "<div class='alert error'>Failed to update password.</div>";
            }
        } else {
            $msg = "<div class='alert error'>Incorrect current password.</div>";
        }
    }
}
?>

<div class="card" style="max-width: 500px; margin: 50px auto;">
    <h2>Change Password 🔑</h2>
    <?= $msg ?>
    <form method="POST">
        <label>Current Password</label>
        <input type="password" name="current_password" required placeholder="Enter current password">
        
        <label>New Password</label>
        <input type="password" name="new_password" required placeholder="Enter new password">
        
        <label>Confirm New Password</label>
        <input type="password" name="confirm_password" required placeholder="Confirm new password">
        
        <button type="submit" class="btn-add">Update Password</button>
        <a href="dashboard.php" class="form-link" style="display: block; text-align: center; margin-top: 15px;">Back to Dashboard</a>
    </form>
</div>

<?php include_once '../includes/footer.php'; ?>
