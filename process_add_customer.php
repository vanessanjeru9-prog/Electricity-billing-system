<?php
include 'database.php';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Collect form values
    $name = trim($_POST['customer_name']);
    $meter = trim($_POST['meter_number']);
    $units = trim($_POST['units_consumed']);

    // Validate required fields
    if ($name == "" || $meter == "" || $units == "") {
        die("Error: All fields are required.");
    }

    // Calculate bill
    if ($units <= 50) {
        $amount = $units * 10;
    } elseif ($units <= 100) {
        $amount = (50 * 10) + ($units - 50) * 15;
    } else {
        $amount = (50 * 10) + (50 * 15) + ($units - 100) * 20;
    }

    // Insert into database
    $query = "INSERT INTO customers (customer_name, meter_number, units_consumed, amount)
              VALUES ('$name', '$meter', '$units', '$amount')";

    if (mysqli_query($conn, $query)) {
        // Redirect to records page
        header("Location: view_record.php?success=1");
        exit();
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }

} else {
    echo "Invalid request.";
}
?>