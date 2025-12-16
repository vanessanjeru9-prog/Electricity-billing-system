<?php
// process.php - robust version that adapts to different column names and DB setups

// Show errors for debugging (remove in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// --- 1) Obtain DB connection (try to include your db.php first) ---
$conn = null;
if (file_exists(_DIR_ . '/db.php')) {
    // db.php should set $conn or create $conn; we'll include it
    include _DIR_ . '/db.php';
    // if db.php used $conn variable, it will be available
}

if (!isset($conn) || !$conn) {
    // fallback connection: adjust database name if yours is different
    $dbHost = '127.0.0.1';
    $dbUser = 'root';
    $dbPass = '';
    $dbName = 'electricity_db'; // default; change if your DB name is different

    $conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    if ($conn->connect_error) {
        die("DB connection failed: " . $conn->connect_error);
    }
}

// Ensure we have a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

// --- 2) Accept multiple possible input names to avoid mismatch issues ---
$input = [];
// list of possible keys for each logical field (left-to-right priority)
$input_candidates = [
    'customer_name' => ['customer_name', 'customers name', 'name'],
    'meter_number'  => ['meter_number', 'meter', 'meter_no', 'meter number'],
    'units'         => ['units', 'units_consumed', 'units consumed', 'unit', 'unit_consumed'],
];

// helper to find first present POST key
foreach ($input_candidates as $key => $candidates) {
    $found = null;
    foreach ($candidates as $c) {
        if (isset($_POST[$c]) && $_POST[$c] !== '') {
            $found = $_POST[$c];
            break;
        }
    }
    $input[$key] = $found !== null ? trim($found) : '';
}

// validate required fields
if ($input['customer_name'] === '' || $input['meter_number'] === '' || $input['units'] === '') {
    die("<h3 style='color:red; text-align:center;'>Error: Please fill all required fields (name, meter number, units).</h3>");
}

// normalize units number
if (!is_numeric($input['units']) || floatval($input['units']) < 0) {
    die("<h3 style='color:red; text-align:center;'>Error: Units must be a non-negative number.</h3>");
}
$units = (int)$input['units'];

// --- 3) Calculate bill (adjust rates here if required) ---
if ($units <= 50) {
    $amount = $units * 10;
} elseif ($units <= 100) {
    $amount = (50 * 10) + (($units - 50) * 15);
} else {
    $amount = (50 * 10) + (50 * 15) + (($units - 100) * 20);
}

// --- 4) Discover actual columns in the target table (customers) ---
$table = 'customers';
$dbName = $conn->real_escape_string($conn->query("SELECT DATABASE()")->fetch_row()[0]);

$cols = [];
$sqlCols = "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ?";
$stmtCols = $conn->prepare($sqlCols);
$stmtCols->bind_param('ss', $dbName, $table);
$stmtCols->execute();
$resCols = $stmtCols->get_result();
while ($r = $resCols->fetch_assoc()) {
    $cols[] = $r['COLUMN_NAME'];
}
$stmtCols->close();

// If table doesn't exist or no columns returned
if (empty($cols)) {
    die("<h3 style='color:red;'>Database error: table '{$table}' not found or has no columns in database '{$dbName}'.</h3>");
}

// Map logical fields to actual column names (if present)
$col_map = [];
// search function to find a column ignoring underscores/spaces and case
function find_col($candidates, $cols) {
    $normCols = [];
    foreach ($cols as $c) $normCols[strtolower(str_replace([' ', '_'], '', $c))] = $c;
    foreach ($candidates as $cand) {
        $key = strtolower(str_replace([' ', '_'], '', $cand));
        if (isset($normCols[$key])) return $normCols[$key];
    }
    return null;
}

// candidate lists used to detect columns
$customer_col = find_col(['customer_name','customersname','name','customer'], $cols);
$meter_col    = find_col(['meter_number','meterno','meter','meternumber'], $cols);
$units_col    = find_col(['units','unitsconsumed','units_consumed','unit','unitconsumed'], $cols);
$amount_col   = find_col(['total_amount','amount','totalamount','total_bill','totalbill'], $cols);
$created_col  = find_col(['created_at','date_created','createdat','created','date'], $cols);

// make sure minimal columns exist to insert
if (!$customer_col || !$meter_col || !$units_col) {
    die("<h3 style='color:red;'>Database columns missing. Required columns (a match for customer, meter, units) not found in table '{$table}'. Found columns: ".htmlspecialchars(implode(', ', $cols))."</h3>");
}

// Build column list/values for insert — include amount if present in table
$insert_cols = [];
$insert_vals = [];
$types = ''; // for bind_param
$bind_values = [];

// customer
$insert_cols[] = $customer_col;
$types .= 's';
$bind_values[] = $input['customer_name'];

// meter
$insert_cols[] = $meter_col;
$types .= 's';
$bind_values[] = $input['meter_number'];

// units
$insert_cols[] = $units_col;
$types .= 'i';
$bind_values[] = $units;

// amount (if table has it)
if ($amount_col) {
    $insert_cols[] = $amount_col;
    $types .= 'd';
    $bind_values[] = $amount;
}

// created_at: if table has created timestamp and you want to explicitly set it from POST (optional)
// but normally if created_col exists and has default CURRENT_TIMESTAMP we can skip inserting it

// Build prepared statement placeholders
$placeholders = implode(',', array_fill(0, count($insert_cols), '?'));
$colList = implode(',', array_map(function($c){ return "$c"; }, $insert_cols));

// prepare and execute
$insertSql = "INSERT INTO {$table} ({$colList}) VALUES ({$placeholders})";
$stmt = $conn->prepare($insertSql);
if ($stmt === false) {
    die("<h3 style='color:red;'>Prepare failed: " . htmlspecialchars($conn->error) . "</h3>");
}

// bind_param requires references
$a_params = [];
$a_params[] = & $types;
for ($i = 0; $i < count($bind_values); $i++) {
    $a_params[] = & $bind_values[$i];
}
call_user_func_array([$stmt, 'bind_param'], $a_params);

if (!$stmt->execute()) {
    die("<h3 style='color:red;'>Insert failed: ".htmlspecialchars($stmt->error)."</h3>");
}

$inserted_id = $stmt->insert_id;
$stmt->close();

// redirect to calculated.php using the values (url-encoded)
$query = http_build_query([
    'name'   => $input['customer_name'],
    'meter'  => $input['meter_number'],
    'units'  => $units,
    'amount' => $amount,
    'id'     => $inserted_id
]);
header("Location: calculated.php?$query");
exit();