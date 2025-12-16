<?php
session_start();
require 'database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'], $_GET['status'])) {
    die("Invalid request");
}

$id = (int)$_GET['id'];
$status = $_GET['status'] === 'PAID' ? 'PAID' : 'UNPAID';

$stmt = $conn->prepare("UPDATE bills SET status=? WHERE id=?");
$stmt->bind_param("si", $status, $id);
$stmt->execute();

header("Location: bills.php?updated=1");
exit();
