<?php
include 'database.php';

// VALIDATE FORM DATA
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $customer_name = trim($_POST['customer_name']);
    $meter_number = trim($_POST['meter_number']);
    $units = trim($_POST['units_consumed']);

    if (empty($customer_name) || empty($meter_number) || empty($units)) {
        die("Error: All fields are required.");
    }

    // BILL CALCULATION
    if ($units <= 50) {
        $amount = $units * 10;
    } elseif ($units <= 100) {
        $amount = (50 * 10) + ($units - 50) * 15;
    } else {
        $amount = (50 * 10) + (50 * 15) + ($units - 100) * 20;
    }

    // INSERT INTO DATABASE
    $query = "INSERT INTO customers (customer_name, meter_number, units_consumed, amount)
              VALUES ('$customer_name', '$meter_number', '$units', '$amount')";

    if (mysqli_query($conn, $query)) {
        header("Location: view_record.php?success=1");
        exit();
    } else {
        echo "Database Error: " . mysqli_error($conn);
    }

} else {
    echo "Invalid request.";
}
?>