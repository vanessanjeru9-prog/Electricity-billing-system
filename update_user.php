<?php
require 'database.php';

$id       = $_POST['id'];
$username = $_POST['username'];
$email    = $_POST['email'];
$password = $_POST['password'];

if (!empty($password)) {
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE users SET username=?, email=?, password=? WHERE id=?");
    $stmt->bind_param("sssi", $username, $email, $hashed, $id);
} else {
    $stmt = $conn->prepare("UPDATE users SET username=?, email=? WHERE id=?");
    $stmt->bind_param("ssi", $username, $email, $id);
}

if ($stmt->execute()) {
    header("Location: user_roles.php?msg=updated");
    exit();
} else {
    die("Update failed: " . $stmt->error);
}
?>
