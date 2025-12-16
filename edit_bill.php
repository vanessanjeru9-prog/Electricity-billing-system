<?php
include 'database.php';

// Load system settings (logo, colors, unit rate)
$settings = $conn->query("SELECT * FROM system_settings LIMIT 1")->fetch_assoc();

$rate = $settings['unit_rate'] ?? 30; 
$primary = $settings['primary_color'] ?? "#003399";
$logo = $settings['logo'] ?? "assets/kplc.png";

// Check for missing ID
if (!isset($_GET['id'])) {
    die("Error: Missing Bill ID");
}

$id = intval($_GET['id']);

// Fetch bill details
$stmt = $conn->prepare("SELECT * FROM bills WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$bill = $stmt->get_result()->fetch_assoc();

if (!$bill) {
    die("Error: Bill not found.");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $customer_name = $_POST['customer_name'];
    $meter_number  = $_POST['meter_number'];
    $units         = $_POST['units'];
    $amount        = $units * $rate;

    $update = $conn->prepare("
        UPDATE bills 
        SET customer_name=?, meter_number=?, units=?, amount=? 
        WHERE id=?");

    $update->bind_param("ssddi", $customer_name, $meter_number, $units, $amount, $id);

    if ($update->execute()) {
        // 🔥 FIXED REDIRECT
        header("Location: bills.php?success=1");
        exit();
    } else {
        $error = "Failed to update bill.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Bill - Kenya Power System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: <?= $primary ?>;
        }

        body {
            background: #eef3fa;
        }

        .kplc-card {
            border-radius: 12px;
            box-shadow: 0px 3px 10px rgba(0,0,0,0.1);
            overflow: hidden;
            border-left: 6px solid var(--primary);
        }

        .kplc-header {
            background: var(--primary);
            color: white;
            padding: 15px 20px;
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .kplc-header img {
            height: 55px;
            background: white;
            padding: 5px;
            border-radius: 5px;
        }

        .btn-kplc {
            background: var(--primary);
            color: white;
        }

        .btn-kplc:hover {
            opacity: .85;
        }
    </style>

</head>
<body>

<div class="container mt-5">

    <div class="card kplc-card">

        <div class="kplc-header">
            <img src="assets/kenya power logo_bg.png" alt="Logo">
            <h4 class="m-0">Edit Electricity Bill</h4>
        </div>

        <div class="card-body">

            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Customer Name</label>
                    <input type="text" name="customer_name" class="form-control"
                           value="<?= $bill['customer_name'] ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Meter Number</label>
                    <input type="text" name="meter_number" class="form-control"
                           value="<?= $bill['meter_number'] ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Units Consumed</label>
                    <input type="number" id="units" name="units" class="form-control"
                           value="<?= $bill['units'] ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Amount (Auto Calculated)</label>
                    <input type="text" id="amount" class="form-control"
                           value="<?= $bill['units'] * $rate ?>" readonly>
                </div>

                <p class="text-muted">
                    <strong>Created:</strong>
                    <?= $bill['created_at'] ? $bill['created_at'] : "Not available" ?>
                </p>

                <button class="btn btn-kplc px-4">Update Bill</button>

                <!-- 🔥 FIXED CANCEL BUTTON -->
                <a href="bills.php" class="btn btn-secondary">Cancel</a>

            </form>

        </div>
    </div>

</div>

<script>
document.getElementById('units').addEventListener('input', function () {
    const rate = <?= $rate ?>;
    document.getElementById('amount').value = this.value * rate;
});
</script>

</body>
</html>
