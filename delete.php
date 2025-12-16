<?php
include 'database.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {

    $id = $_GET['id'];

    // Delete ONLY one row safely
    $query = "DELETE FROM customers WHERE id = $id LIMIT 1";

    if (mysqli_query($conn, $query)) {
        header("Location: view_record.php");
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }

} else {
    echo "Invalid request!";
}
?>
