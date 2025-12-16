<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$conn = new mysqli("localhost", "root", "", "electricity_db");
if ($conn->connect_error) {
    die(json_encode(["error" => "DB connection failed"]));
}

/* -------------------------
   READ FILTERS 
-------------------------- */
$from     = $_GET['from'] ?? '';
$to       = $_GET['to'] ?? '';
$customer = $_GET['customer'] ?? '';

$where = [];
if ($from)     $where[] = "created_at >= '" . $conn->real_escape_string($from) . " 00:00:00'";
if ($to)       $where[] = "created_at <= '" . $conn->real_escape_string($to) . " 23:59:59'";
if ($customer) $where[] = "customer_name = '" . $conn->real_escape_string($customer) . "'";

$whereClause = count($where) ? ("WHERE " . implode(" AND ", $where)) : "";

/* -------------------------
   TOTAL REVENUE
-------------------------- */
$totalRevenue = 0;
$q = $conn->query("SELECT SUM(amount) AS total FROM bills $whereClause");
if ($q && $r = $q->fetch_assoc()) {
    $totalRevenue = intval($r['total']);
}

/* -------------------------
   MONTHLY REVENUE
-------------------------- */
$months = [];
$monthlyRevenue = [];

$sql = "
    SELECT DATE_FORMAT(created_at, '%Y-%m') AS month, 
           SUM(amount) AS total_amount
    FROM bills
    $whereClause
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY month ASC
";

$res = $conn->query($sql);
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $months[] = $row['month'];
        $monthlyRevenue[] = intval($row['total_amount']);
    }
}

/* -------------------------
   MONTHLY UNITS
-------------------------- */
$monthlyUnits = [];

$sql2 = "
    SELECT DATE_FORMAT(created_at, '%Y-%m') AS month, 
           SUM(units) AS total_units
    FROM bills
    $whereClause
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY month ASC
";

$res2 = $conn->query($sql2);
if ($res2) {
    while ($row = $res2->fetch_assoc()) {
        $monthlyUnits[] = intval($row['total_units']);
    }
}

/* -------------------------
   RECENT BILLS (latest 10)
-------------------------- */
$recent = [];
$sql3 = "SELECT * FROM bills $whereClause ORDER BY created_at DESC LIMIT 10";
$res3 = $conn->query($sql3);

while ($row = $res3->fetch_assoc()) {
    $recent[] = $row;
}

/* -------------------------
   SEND JSON RESPONSE
-------------------------- */
echo json_encode([
    "total_revenue"   => $totalRevenue,
    "months"          => $months,
    "monthly_revenue" => $monthlyRevenue,
    "monthly_units"   => $monthlyUnits,
    "recent_bills"    => $recent
]);

?>
