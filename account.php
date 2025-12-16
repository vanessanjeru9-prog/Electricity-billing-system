<?php
// account.php
session_start();
require 'database.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$user_id = intval($_SESSION['user_id']);

$stmt = $conn->prepare("SELECT username, email, fullname, phone, profile_photo, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
if (!$user) die("User not found.");

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    // fetch hashed password
    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stored = $stmt->get_result()->fetch_assoc();

    if (!password_verify($current, $stored['password'])) {
        $errors[] = "Current password incorrect.";
    } elseif (strlen($new) < 6) {
        $errors[] = "New password must be at least 6 characters.";
    } elseif ($new !== $confirm) {
        $errors[] = "Passwords do not match.";
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hash, $user_id);
        if ($stmt->execute()) $success = "Password updated successfully.";
        else $errors[] = "Database error.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Account</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style> body{background:#f4f6f9;} .card{max-width:800px;margin:40px auto;} .avatar{width:80px;height:80px;border-radius:50%;object-fit:cover;} </style>
</head>
<body>
<div class="container">
    <div class="card shadow p-4">
        <div class="d-flex align-items-center mb-3">
            <img src="<?= htmlspecialchars($user['profile_photo'] ?: '/mnt/data/D325F325-1FA5-49C3-B602-CF48B649CC3D.jpeg'); ?>" class="avatar me-3">
            <div>
                <h5 class="mb-0"><?= htmlspecialchars($user['username']); ?></h5>
                <small class="text-muted"><?= htmlspecialchars($user['email']); ?></small>
            </div>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success); ?></div>
        <?php endif; ?>
        <?php if ($errors): ?>
            <div class="alert alert-danger"><ul><?php foreach($errors as $e) echo "<li>" . htmlspecialchars($e) . "</li>"; ?></ul></div>
        <?php endif; ?>

        <h6>Change Password</h6>
        <form method="POST">
            <div class="mb-2">
                <input type="password" name="current_password" class="form-control" placeholder="Current password" required>
            </div>
            <div class="mb-2">
                <input type="password" name="new_password" class="form-control" placeholder="New password" required>
            </div>
            <div class="mb-3">
                <input type="password" name="confirm_password" class="form-control" placeholder="Confirm new password" required>
            </div>
            <button name="change_password" class="btn btn-primary">Update Password</button>
        </form>

        <hr>
        <a href="profile_settings.php" class="btn btn-outline-secondary mt-3">Edit Profile</a>
    </div>
</div>
</body>
</html>