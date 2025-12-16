<?php
session_start();
require 'database.php'; // your DB connection

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $current_password = $_POST["current_password"];
    $new_password = $_POST["new_password"];
    $confirm_password = $_POST["confirm_password"];
    $user_id = $_SESSION['user_id'];

    // fetch current hashed password
    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($db_password_hash);
    $stmt->fetch();
    $stmt->close();

    // verify current password
    if (!password_verify($current_password, $db_password_hash)) {
        $message = "<div class='error'>Current password is incorrect.</div>";
    } elseif ($new_password !== $confirm_password) {
        $message = "<div class='error'>New passwords do not match.</div>";
    } elseif (strlen($new_password) < 6) {
        $message = "<div class='error'>Password must be at least 6 characters.</div>";
    } else {
        // hash new password
        $new_hash = password_hash($new_password, PASSWORD_DEFAULT);

        $update = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $update->bind_param("si", $new_hash, $user_id);

        if ($update->execute()) {
            $message = "<div class='success'>Password updated successfully.</div>";
        } else {
            $message = "<div class='error'>Failed to update password.</div>";
        }

        $update->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Change Password - Kenya Power System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f6ff;
        }
        .container {
            width: 400px;
            margin: 80px auto;
            padding: 25px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 10px #cccccc;
            border-left: 6px solid #0057b7;
        }
        h2 {
            color: #0057b7;
            text-align: center;
        }
        label {
            font-weight: bold;
            color: #333;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
        }
        .btn {
            width: 100%;
            background: #009640;
            padding: 10px;
            color: white;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }
        .btn:hover {
            background: #007c34;
        }
        .success {
            background: #d0ffd6;
            padding: 10px;
            border-left: 4px solid #00b846;
            margin-bottom: 10px;
        }
        .error {
            background: #ffd6d6;
            padding: 10px;
            border-left: 4px solid #ff4b4b;
            margin-bottom: 10px;
        }
        .back {
            display: block;
            margin-top: 15px;
            text-align: center;
            text-decoration: none;
            color: #0057b7;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Change Password</h2>

    <?= $message ?>

    <form action="" method="POST">
        <label>Current Password</label>
        <input type="password" name="current_password" required>

        <label>New Password</label>
        <input type="password" name="new_password" required>

        <label>Confirm New Password</label>
        <input type="password" name="confirm_password" required>

        <button type="submit" class="btn">Update Password</button>
    </form>

    <a class="back" href="dashboard.php">← Back to Dashboard</a>
</div>

</body>
</html>
