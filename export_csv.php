<?php
// export_csv.php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$conn = new mysqli("localhost","root","","electricity_db");
if($conn->connect_error) die("DB error");

// Read filters
$from = $_GET['from'] ?? null;
$to   = $_GET['to'] ?? null;
$customer = $_GET['customer'] ?? null;

$conds = [];
if ($from) $conds[] = "created_at >= '" . $conn->real_escape_string($from) . " 00:00:00'";
if ($to)   $conds[] = "created_at <= '" . $conn->real_escape_string($to) . " 23:59:59'";
if ($customer) $conds[] = "customer_name LIKE '%" . $conn->real_escape_string($customer) . "%'";
$where = count($conds) ? "WHERE " . implode(" AND ", $conds) : "";

$sql = "SELECT id, customer_name, meter_number, units, amount, created_at FROM bills $where ORDER BY created_at DESC";
$res = $conn->query($sql);

// send CSV headers
$filename = "bills_export_" . date('Ymd_His') . ".csv";
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename='.$filename);

// open output
$out = fopen('php://output', 'w');
fputcsv($out, ['ID','Customer','Meter Number','Units','Amount','Created At']);

// rows
if ($res) {
    while ($row = $res->fetch_assoc()) {
        fputcsv($out, [
            $row['id'],
            $row['customer_name'],
            $row['meter_number'],
            $row['units'],
            $row['amount'],
            $row['created_at']
        ]);
    }
}

fclose($out);
exit();
