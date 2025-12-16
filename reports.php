<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "electricity_db", 3306);
if ($conn->connect_error) die("DB connection failed: " . $conn->connect_error);

// Summary counts
$total_customers = $conn->query("SELECT COUNT(*) AS total FROM customers")->fetch_assoc()['total'] ?? 0;
$total_bills     = $conn->query("SELECT COUNT(*) AS total FROM bills")->fetch_assoc()['total'] ?? 0;

// Filters
$filter_from = $_GET['from'] ?? '';
$filter_to   = $_GET['to'] ?? '';
$filter_customer = $_GET['customer'] ?? '';

// Fetch customers for dropdown
$customers_res = $conn->query("SELECT DISTINCT customer_name FROM bills ORDER BY customer_name");
$customers = [];
if ($customers_res) while ($r = $customers_res->fetch_assoc()) $customers[] = $r['customer_name'];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Reports - Kenya Power E-Billing</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    body{background:#f5f7fa;font-family:Inter,Arial;}
    .card-stat{padding:20px;background:#fff;border-radius:12px;box-shadow:0 6px 20px rgba(0,0,0,.05);text-align:center;}
    .report-table{background:#fff;padding:18px;border-radius:12px;box-shadow:0 6px 20px rgba(0,0,0,.05);}
    canvas{min-height:260px !important;}
  </style>
</head>
<body>

<div class="container">

  <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
    <h3>Reports & Analytics</h3>
    <a href="dashboard.php" class="btn btn-secondary btn-sm">Back</a>
  </div>

  <!-- Stats -->
  <div class="row g-3 mb-3">
    <div class="col-md-4"><div class="card-stat"><i class="fa fa-users fa-2x text-primary"></i><h6>Total Customers</h6><h3><?=intval($total_customers)?></h3></div></div>
    <div class="col-md-4"><div class="card-stat"><i class="fa fa-file-invoice-dollar fa-2x text-success"></i><h6>Total Bills</h6><h3><?=intval($total_bills)?></h3></div></div>
    <div class="col-md-4"><div class="card-stat"><i class="fa fa-coins fa-2x text-warning"></i><h6>Total Revenue (Ksh)</h6><h3 id="totalRevenue">Loading...</h3></div></div>
  </div>

  <!-- Filters -->
  <div class="report-table mb-3">
    <form method="get" class="row g-2">
      <div class="col-md-3">
        <label>From</label>
        <input type="date" name="from" class="form-control" value="<?=$filter_from?>">
      </div>
      <div class="col-md-3">
        <label>To</label>
        <input type="date" name="to" class="form-control" value="<?=$filter_to?>">
      </div>
      <div class="col-md-4">
        <label>Customer</label>
        <select name="customer" class="form-select">
          <option value="">All</option>
          <?php foreach($customers as $c): ?>
            <option value="<?=$c?>" <?=$filter_customer === $c ? 'selected':''?>><?=$c?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2 mt-4">
        <button class="btn btn-primary w-100">Apply</button>
      </div>
    </form>
  </div>

  <!-- Charts -->
  <div class="row g-3 mb-3">
    <div class="col-lg-8">
      <div class="report-table">
        <h6>Monthly Revenue</h6>
        <canvas id="revenueChart"></canvas>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="report-table">
        <h6>Units per Month</h6>
        <canvas id="unitsChart"></canvas>
      </div>
    </div>
  </div>

  <!-- Recent Bills -->
  <div class="report-table mb-5">
    <h6>Recent Billing Activity</h6>
    <div class="table-responsive">
      <table class="table table-hover">
        <thead class="table-dark">
          <tr>
            <th>ID</th><th>Customer</th><th>Meter</th><th>Units</th><th>Amount</th><th>Date</th><th>Actions</th>
          </tr>
        </thead>
        <tbody id="recentRows"></tbody>
      </table>
    </div>
  </div>

</div>

<script>
async function loadReports(){
  const params = new URLSearchParams(window.location.search);
  const res = await fetch("charts_data.php?" + params.toString());
  const data = await res.json();

  document.getElementById("totalRevenue").textContent = new Intl.NumberFormat().format(data.total_revenue);

  let tbody = document.getElementById("recentRows");
  tbody.innerHTML = "";
  data.recent_bills.forEach(b => {
    tbody.innerHTML += `
      <tr>
        <td>${b.id}</td>
        <td>${b.customer_name}</td>
        <td>${b.meter_number}</td>
        <td>${b.units}</td>
        <td>${b.amount}</td>
        <td>${b.created_at}</td>
        <td>
          <a href="view_bill.php?id=${b.id}" class="btn btn-sm btn-info">View</a>
          <a href="edit_bill.php?id=${b.id}" class="btn btn-sm btn-warning">Edit</a>
          <a href="delete_bill.php?id=${b.id}" onclick="return confirm('Delete this bill?')" class="btn btn-sm btn-danger">Delete</a>
        </td>
      </tr>`;
  });

  drawRevenueChart(data.months, data.monthly_revenue);
  drawUnitsChart(data.months, data.monthly_units);
}

function drawRevenueChart(labels, dataArr){
  new Chart(document.getElementById("revenueChart"), {
    type: 'line',
    data: {
      labels,
      datasets: [{
        label:"Revenue (Ksh)",
        data:dataArr,
        borderColor:"#0057B7",
        backgroundColor:"rgba(0,87,183,0.15)",
        fill:true,
        tension:0.2
      }]
    },
    options:{responsive:true,plugins:{legend:{display:false}}}
  });
}

function drawUnitsChart(labels, dataArr){
  new Chart(document.getElementById("unitsChart"), {
    type:'bar',
    data:{
      labels,
      datasets:[{label:"Units", data:dataArr, backgroundColor:"#F2994A"}]
    },
    options:{responsive:true,plugins:{legend:{display:false}}}
  });
}

loadReports();
</script>

</body>
</html>
