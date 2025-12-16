<?php
require 'database.php';

// total income per month last 6 months
$sql = "SELECT DATE_FORMAT(created_at,'%Y-%m') as mon, SUM(amount) as total_amt, SUM(units) as total_units
        FROM bills
        WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
        GROUP BY mon
        ORDER BY mon";
$res = $conn->query($sql);
$data = [];
$labels = [];
$amounts = [];
$units = [];
while($r = $res->fetch_assoc()){
  $labels[] = $r['mon'];
  $amounts[] = (float)$r['total_amt'];
  $units[] = (int)$r['total_units'];
}
echo json_encode(['labels'=>$labels,'amounts'=>$amounts,'units'=>$units]);
