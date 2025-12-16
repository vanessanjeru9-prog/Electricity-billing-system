<?php
session_start();

/* AUTH CHECK */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

/* DB CONNECTION */
$conn = new mysqli("localhost", "root", "", "electricity_db");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

/* LOAD CUSTOMERS */
$customers = [];
$res = $conn->query("SELECT id, full_name, meter_number FROM customers ORDER BY full_name ASC");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $customers[] = $row;
    }
}

/* LOAD SETTINGS (KEY–VALUE TABLE) */
$tariff_rate = 0;
$standing_charge = 0;

$settings = $conn->query("SELECT setting_key, setting_value FROM settings");
if ($settings) {
    while ($s = $settings->fetch_assoc()) {
        if ($s['setting_key'] === 'tariff_rate') {
            $tariff_rate = (float)$s['setting_value'];
        }
        if ($s['setting_key'] === 'standing_charge') {
            $standing_charge = (float)$s['setting_value'];
        }
    }
}

/* FORM HANDLING */
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $customer_name = trim($_POST['customer_name'] ?? '');
    $meter_number  = trim($_POST['meter_number'] ?? '');
    $units         = is_numeric($_POST['units'] ?? '') ? (float)$_POST['units'] : null;
    $status        = ($_POST['status'] === 'PAID') ? 'PAID' : 'UNPAID';

    if ($customer_name === '') $errors[] = "Customer is required.";
    if ($meter_number === '') $errors[] = "Meter number is required.";
    if ($units === null || $units < 0) $errors[] = "Enter valid units.";

    $amount = round(($units * $tariff_rate) + $standing_charge, 2);

    if (empty($errors)) {
        $stmt = $conn->prepare(
            "INSERT INTO bills 
             (customer_name, meter_number, units, amount, status, created_at)
             VALUES (?, ?, ?, ?, ?, NOW())"
        );

        if (!$stmt) {
            $errors[] = "Prepare failed: " . $conn->error;
        } else {
            $stmt->bind_param("ssdds", $customer_name, $meter_number, $units, $amount, $status);

            if ($stmt->execute()) {
                header("Location: bills.php?success=1");
                exit();
            } else {
                $errors[] = "Insert failed: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Bill • Kenya Power</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
:root{
  --kp-blue:#002B7F;
  --kp-yellow:#FCD000;
}
body{background:#f5f7fa;font-family:Inter,Arial;}
.card{border-radius:14px;}
.btn-kp{background:var(--kp-blue);color:#fff;font-weight:700;}
.btn-kp:hover{background:#0046b0;}
.calc-box{background:#eef2f8;padding:15px;border-radius:10px;}
</style>
</head>

<body>

<div class="container mt-5" style="max-width:900px">

<h3 class="mb-2"><i class="fa fa-file-invoice-dollar"></i> Add New Bill</h3>
<p class="text-muted">Create a new electricity bill</p>

<?php if ($errors): ?>
<div class="alert alert-danger">
<ul class="mb-0">
<?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
</ul>
</div>
<?php endif; ?>

<div class="card p-4 shadow-sm">

<form method="POST" id="billForm">

<div class="row g-3">

<div class="col-md-6">
<label>Customer</label>
<select id="customerSelect" class="form-select" required>
<option value="">-- Select Customer --</option>
<?php foreach ($customers as $c): ?>
<option 
    data-name="<?= htmlspecialchars($c['full_name']) ?>"
    data-meter="<?= htmlspecialchars($c['meter_number']) ?>">
    <?= htmlspecialchars($c['full_name']) ?>
</option>
<?php endforeach; ?>
</select>
</div>

<div class="col-md-6">
<label>Meter Number</label>
<input type="text" name="meter_number" id="meterInput" class="form-control" required>
</div>

<div class="col-md-4">
<label>Units (kWh)</label>
<input type="number" step="0.01" min="0" name="units" id="units" class="form-control" required>
</div>

<div class="col-md-4">
<label>Status</label>
<select name="status" class="form-select">
<option value="UNPAID">Unpaid</option>
<option value="PAID">Paid</option>
</select>
</div>

<div class="col-md-4">
<label>Tariff Rate (KES)</label>
<input type="number" class="form-control" id="rate" value="<?= $tariff_rate ?>" readonly>
</div>

<div class="col-md-4">
<label>Standing Charge (KES)</label>
<input type="number" class="form-control" id="standing" value="<?= $standing_charge ?>" readonly>
</div>

<div class="col-md-6">
<label>Total Amount</label>
<div class="calc-box">
<strong id="totalText">KES 0.00</strong>
</div>
</div>

<input type="hidden" name="customer_name" id="customerName">

<div class="col-12 mt-3">
<button class="btn btn-kp">Save Bill</button>
<a href="bills.php" class="btn btn-secondary">Cancel</a>
</div>

</div>
</form>

</div>
</div>

<script>
const customerSelect = document.getElementById('customerSelect');
const meterInput = document.getElementById('meterInput');
const customerName = document.getElementById('customerName');
const units = document.getElementById('units');
const rate = document.getElementById('rate');
const standing = document.getElementById('standing');
const totalText = document.getElementById('totalText');

customerSelect.addEventListener('change', () => {
    const opt = customerSelect.selectedOptions[0];
    meterInput.value = opt.dataset.meter || '';
    customerName.value = opt.dataset.name || '';
});

function recalc(){
    let total = (parseFloat(units.value)||0) * (parseFloat(rate.value)||0) + (parseFloat(standing.value)||0);
    totalText.innerText = "KES " + total.toFixed(2);
}
units.addEventListener('input', recalc);
</script>

</body>
</html>