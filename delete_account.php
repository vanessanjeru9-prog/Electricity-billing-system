<?php
// OPTIONAL: delete_account.php — remove user account (use with caution)
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: profile.php");
    exit();
}
// simple confirmation check
if (!isset($_POST['confirm']) || $_POST['confirm'] !== 'DELETE') {
    $_SESSION['delete_error'] = "You must type DELETE to confirm account removal.";
    header("Location: profile.php");
    exit();
}

$host = "localhost"; $dbuser = "root"; $dbpass = ""; $dbname = "electricity_db";
$conn = new mysqli($host, $dbuser, $dbpass, $dbname);
if ($conn->connect_error) die("DB error");

$uid = intval($_SESSION['user_id']);
$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i", $uid);
if ($stmt->execute()) {
    $stmt->close();
    session_unset();
    session_destroy();
    header("Location: login.php?deleted=1");
    exit();
} else {
    $_SESSION['delete_error'] = "Failed to delete account.";
    header("Location: profile.php");
    exit();
}
