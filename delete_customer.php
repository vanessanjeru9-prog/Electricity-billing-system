<?php
require 'database.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid request");
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("DELETE FROM bills WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: bills.php?msg=deleted");
    exit;
} else {
    die("Delete failed: " . $stmt->error);
}
?>

