<?php
session_start();
require 'database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'] ?? 'user';
$fullname = $_SESSION['fullname'] ?? $username;
$profile_photo = $_SESSION['profile_photo'] ?? 'assets/default.png';

/* FETCH ALL BILLS */
$sql = "SELECT * FROM bills ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Bills • Kenya Power</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
:root{
  --kp-blue:#002B7F;
  --kp-blue-2:#0057B7;
  --kp-yellow:#FCD000;
  --bg:#F5F7FA;
  --card:#fff;
  --muted:#6b7280;
  --shadow:0 8px 22px rgba(2,6,23,0.08);
  --radius:14px;
}
body{
  background:var(--bg);
  font-family:Inter;
  margin:0;
  color:#081225;
}

/* TOPBAR */
.topbar{
  height:64px;
  background:linear-gradient(90deg,var(--kp-blue),var(--kp-blue-2));
  color:white;
  position:fixed;
  top:0;left:0;right:0;
  z-index:50;
  display:flex;
  align-items:center;
  justify-content:space-between;
  padding:0 20px;
}

/* SIDEBAR */
.sidebar{
  width:260px;
  position:fixed;
  top:64px;
  left:0;
  bottom:0;
  background:linear-gradient(180deg,var(--kp-blue),var(--kp-blue-2));
  color:white;
  padding:20px 14px;
  display:flex;
  flex-direction:column; /* IMPORTANT */
}

/* SIDEBAR LINKS */
.nav-item{
  display:flex;
  align-items:center;
  gap:12px;
  padding:14px 16px;
  border-radius:10px;
  text-decoration:none;
  color:white;
  font-weight:600;
  margin-bottom:10px;
}
.nav-item:hover{
  background:rgba(255,255,255,.12);
}
.nav-item.active{
  background:rgba(252,208,0,.25);
  color:#002B7F;
}

/* MAIN */
.main{
  margin-left:260px;
  padding:90px 24px;
}

.table-card{
  padding:22px;
  background:var(--card);
  border-radius:14px;
  box-shadow:var(--shadow);
  margin-top:18px;
}

.btn-kp{
  background:var(--kp-blue-2);
  color:white;
  border:0;
  padding:8px 14px;
  border-radius:10px;
  font-weight:700;
}

.search-box{
  display:flex;
  gap:12px;
  margin-bottom:16px;
}
.search-box input{
  border-radius:10px;
  padding:10px;
  border:1px solid #d0d6e1;
  flex:1;
}
</style>
</head>

<body>

<!-- TOPBAR -->
<div class="topbar">
  <h4 style="margin:0;font-weight:700;">Kenya Power • Bills</h4>
  <img src="<?= $profile_photo ?>" style="width:40px;height:40px;border-radius:50%;">
</div>

<!-- SIDEBAR -->
<div class="sidebar">
  <a class="nav-item" href="dashboard.php"><i class="fa fa-house"></i> Dashboard</a>
  <a class="nav-item" href="customers.php"><i class="fa fa-users"></i> Customers</a>
  <a class="nav-item active" href="bills.php"><i class="fa fa-file-invoice-dollar"></i> Bills</a>
  <a class="nav-item" href="reports.php"><i class="fa fa-chart-line"></i> Reports</a>
  <a class="nav-item" href="settings.php"><i class="fa fa-gear"></i> Settings</a>
  <a class="nav-item" style="margin-top:auto;" href="logout.php">
    <i class="fa fa-sign-out-alt"></i> Logout
  </a>
</div>

<!-- MAIN -->
<div class="main">

<h2 style="font-weight:700;">Electricity Bills</h2>
<p style="color:var(--muted);">Manage customer invoices, payments & arrears</p>

<div class="search-box">
  <input type="text" placeholder="Search by customer, bill number or meter...">
  <a href="add_bill.php" class="btn-kp">+ New Bill</a>
</div>

<div class="table-card">
<table class="table table-hover align-middle">
<thead>
<tr>
  <th>Bill No.</th>
  <th>Customer</th>
  <th>Meter</th>
  <th>Amount (KES)</th>
  <th>Status</th>
  <th>Date</th>
  <th>Actions</th>
</tr>
</thead>

<tbody>
<?php if ($result && $result->num_rows > 0): ?>
<?php while ($row = $result->fetch_assoc()): ?>
<tr>
  <td>#<?= $row['id']; ?></td>
  <td><?= htmlspecialchars($row['customer_name']); ?></td>
  <td><?= htmlspecialchars($row['meter_number']); ?></td>
  <td><?= number_format($row['amount'], 2); ?></td>

  <!-- ✅ FIXED STATUS -->
  <td>
    <?php if ($row['status'] === 'PAID'): ?>
      <span class="badge bg-success">Paid</span>
    <?php else: ?>
      <span class="badge bg-danger">Unpaid</span>
    <?php endif; ?>
  </td>

  <td><?= date('M d, Y', strtotime($row['created_at'])); ?></td>
  <td>
    <a href="invoice.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-primary">View</a>
    <a href="edit_bill.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
    <a href="delete_bill.php?id=<?= $row['id']; ?>"
       onclick="return confirm('Delete this bill?');"
       class="btn btn-sm btn-danger">Delete</a>
  </td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
  <td colspan="7" class="text-center">No bills found</td>
</tr>
<?php endif; ?>
</tbody>
</table>
</div>

</div>
</body>
</html>
