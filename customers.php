<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// DB connection — change if you use database.php
$host = "localhost"; $dbuser = "root"; $dbpass = ""; $dbname = "electricity_db";
$conn = new mysqli($host, $dbuser, $dbpass, $dbname);
if ($conn->connect_error) die("DB connection failed: " . $conn->connect_error);

$username = $_SESSION['username'] ?? 'user';
$fullname = $_SESSION['fullname'] ?? $username;
$profile_photo = $_SESSION['profile_photo'] ?? 'assets/default.png';

$errors = [];
$success = "";

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name = trim($_POST['customer_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $meter_number = trim($_POST['meter_number'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $location = trim($_POST['location'] ?? '');

    // Basic validation
    if ($customer_name === '') $errors[] = "Customer name is required.";
    if ($meter_number === '') $errors[] = "Meter number is required.";
    if ($phone === '') $errors[] = "Phone number is required.";
    if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email address is invalid.";

    if (empty($errors)) {
        // Prepared insert
        $stmt = $conn->prepare("INSERT INTO customers (full_name, email, meter_number, phone, location, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("sssss", $customer_name, $email, $meter_number, $phone, $location);
        if ($stmt->execute()) {
            $success = "Customer added successfully.";
            // Redirect to customers list after short delay
            header("Location: customers.php?msg=customer_added");
            exit();
        } else {
            $errors[] = "Insert failed: " . $conn->error;
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Add Customer • Kenya Power</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <!-- Bootstrap + icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style>
    :root{--kp-blue:#002B7F;--kp-blue-2:#0057B7;--bg:#F5F7FA;--card:#fff;--muted:#6b7280;--radius:12px;}
    body{font-family:Inter;margin:0;background:var(--bg);}
    .topbar{height:64px;background:linear-gradient(90deg,var(--kp-blue),var(--kp-blue-2));color:white;display:flex;align-items:center;justify-content:space-between;padding:0 20px;position:fixed;top:0;left:0;right:0;z-index:60}
    .sidebar{width:260px;position:fixed;top:64px;left:0;bottom:0;background:linear-gradient(180deg,var(--kp-blue),var(--kp-blue-2));color:white;padding:18px;overflow:auto}
    .sidebar.collapsed{transform:translateX(-280px)}
    .main{margin-left:260px;padding:94px 24px 40px;transition:.3s}
    .main.full{margin-left:0}
    .form-card{background:var(--card);padding:20px;border-radius:var(--radius);box-shadow:0 10px 30px rgba(2,6,23,0.06)}
    .btn-kp{background:var(--kp-blue-2);color:#fff;border:0;padding:8px 14px;border-radius:10px;font-weight:700}
    label{font-weight:600}
    .small-muted{color:var(--muted);font-size:13px}
  </style>
</head>
<body>
  <header class="topbar">
    <a class="brand" href="dashboard.php" style="display:flex;align-items:center;gap:10px;color:white;text-decoration:none">
      <img src="assets/kenya power logo_bg.png " alt="logo" style="height:36px;border-radius:6px;background:white;padding:6px">
      <strong>Kenya Power</strong>
    </a>
    <div style="display:flex;gap:12px;align-items:center">
      <div style="background:var(--kp-yellow);color:#07244a;padding:6px 10px;border-radius:14px;font-weight:700">*977#</div>
      <img src="<?= htmlspecialchars($profile_photo) ?>" alt="pf" style="width:40px;height:40px;border-radius:50%">
    </div>
  </header>

  <nav class="sidebar" id="sidebar">
    <a class="nav-item" href="dashboard.php" style="display:block;padding:12px;color:white;text-decoration:none;margin-bottom:6px">Dashboard</a>
    <a class="nav-item active" href="customers.php" style="display:block;padding:12px;color:white;text-decoration:none;margin-bottom:6px">Customers</a>
    <a class="nav-item" href="bills.php" style="display:block;padding:12px;color:white;text-decoration:none;margin-bottom:6px">Bills</a>
    <a class="nav-item" href="reports.php" style="display:block;padding:12px;color:white;text-decoration:none;margin-bottom:6px">Reports</a>
    <a class="nav-item" href="settings.php" style="display:block;padding:12px;color:white;text-decoration:none;margin-top:20px">Settings</a>
  </nav>

  <main class="main" id="main">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
      <div>
        <h3 style="margin:0">Add Customer</h3>
        <div class="small-muted">Create a new customer record</div>
      </div>
      <div><a href="customers.php" class="btn-kp">Back to List</a></div>
    </div>

    <div class="form-card">
      <?php if(!empty($errors)): ?>
        <div class="alert alert-danger">
          <?php foreach($errors as $e) echo htmlspecialchars($e) . "<br>"; ?>
        </div>
      <?php endif; ?>

      <?php if($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
      <?php endif; ?>

      <form method="POST" novalidate>
        <div class="mb-3">
          <label>Full name</label>
          <input type="text" name="customer_name" class="form-control" value="<?= htmlspecialchars($_POST['customer_name'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
          <label>Email </label>
          <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label>Meter Number</label>
            <input type="text" name="meter_number" class="form-control" value="<?= htmlspecialchars($_POST['meter_number'] ?? '') ?>" required>
          </div>
          <div class="col-md-6 mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required>
          </div>
        </div>

        <div class="mb-3">
          <label>Location</label>
          <input type="text" name="location" class="form-control" value="<?= htmlspecialchars($_POST['location'] ?? '') ?>">
        </div>

        <div style="display:flex;gap:10px;justify-content:flex-end">
          <button type="submit" class="btn btn-secondary">Save & New</button>
          <button type="submit" class="btn-kp">Save Customer</button>
        </div>
      </form>
    </div>
  </main>

  <script>
    // responsive sidebar: collapse on small screens
    function initSidebar(){
      const sidebar = document.getElementById('sidebar');
      function resize(){ if(window.innerWidth <= 992) sidebar.classList.add('collapsed'); else sidebar.classList.remove('collapsed'); }
      window.addEventListener('resize',resize);
      resize();
    }
    initSidebar();
  </script>
</body>
</html>
