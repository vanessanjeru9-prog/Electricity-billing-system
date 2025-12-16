<?php
// DEVELOPMENT helpers — show errors so we can debug line numbers
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// include DB connection (must set $conn)
require_once 'database.php';

// quick safety: ensure $conn exists
if (!isset($conn) || !$conn) {
    die('<p style="color:red">DB connection not found. Check database.php</p>');
}

// Only accept POST submissions
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Redirect non-POST access back to the index page
    header('Location: index.php');
    exit();
}

try {
    // === 1. Read & validate inputs ===
    $customer_name = isset($_POST['customer_name']) ? trim($_POST['customer_name']) : '';
    $meter_number  = isset($_POST['meter_number'])  ? trim($_POST['meter_number'])  : '';
    $units_raw     = isset($_POST['units'])         ? trim($_POST['units'])         : '';

    // L29: Validation check that was causing the error if fields were empty
    if ($customer_name === '' || $meter_number === '' || $units_raw === '') {
        // Redirect back to index.php with an error message
        $error_msg = urlencode('Please fill all required fields (Customer Name, Meter Number, Units).');
        header("Location: index.php?error=$error_msg");
        exit();
    }

    if (!is_numeric($units_raw) || (float)$units_raw < 0) {
        $error_msg = urlencode('Units must be a non-negative number.');
        header("Location: index.php?error=$error_msg");
        exit();
    }

    // normalize units as integer 
    $units = (int)$units_raw;

    // === 2. Billing logic (edit rates here) ===
    if ($units <= 50) {
        $total_amount = $units * 10.0;
    } elseif ($units <= 100) {
        // (50 * 10) for the first 50 units, plus remaining units at 15
        $total_amount = (50 * 10.0) + (($units - 50) * 15.0);
    } else {
        // (50 * 10) + (50 * 15) for the first 100 units, plus remaining units at 20
        $total_amount = (50 * 10.0) + (50 * 15.0) + (($units - 100) * 20.0);
    }

    // === 3. Prepared INSERT ===
    $sql = "INSERT INTO customers (customer_name, meter_number, units_consumed, total_amount)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        throw new Exception('Prepare failed: ' . $conn->error);
    }

    // bind: s = string, s = string, i = integer, d = double (for total_amount)
    $stmt->bind_param('ssid', $customer_name, $meter_number, $units, $total_amount);

    $stmt->execute();

    // get inserted id 
    $insert_id = $stmt->insert_id;

    $stmt->close();

    // === 4. Redirect to calculated.php with values (URL-encoded) ===
    $qs = http_build_query([
        'name'   => $customer_name,
        'meter'  => $meter_number,
        'units'  => $units,
        'amount' => number_format($total_amount, 2), // format for display
        'id'     => $insert_id
    ]);

    header("Location: calculated.php?$qs");
    exit();

} catch (mysqli_sql_exception $mse) {
    // Database-specific error 
    error_log("DB Error: " . $mse->getMessage() . " in " . $mse->getFile() . " on line " . $mse->getLine());
    $error_msg = urlencode('A database error occurred. Please try again or contact support.');
    header("Location: index.php?error=$error_msg");
    exit();
} catch (Exception $e) {
    // Validation or other exceptions
    error_log("App Error: " . $e->getMessage() . " in " . $e->getFile() . " on line " . $e->getLine());
    $error_msg = urlencode($e->getMessage());
    header("Location: index.php?error=$error_msg");
    exit();
}