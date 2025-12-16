<?php
session_start();
require 'database.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) die("Invalid request");
$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM bills WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$bill = $stmt->get_result()->fetch_assoc();
if (!$bill) die("Bill not found");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>View Bill #<?= $bill['id']; ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f8fbff">
<div class="container" style="margin-top:30px">
  <div class="card p-4">
    <div class="d-flex justify-content-between">
      <h4>Invoice #<?= $bill['id']; ?></h4>
      <div>
        <a class="btn btn-secondary btn-sm" href="bills.php">Back</a>
        <a class="btn btn-success btn-sm" href="invoice.php?id=<?= $bill['id']; ?>" target="_blank">Download PDF</a>
      </div>
    </div>

    <hr>
    <div class="row">
      <div class="col-md-6">
        <strong>Customer:</strong> <?= htmlspecialchars($bill['customer_name']); ?><br>
        <strong>Meter #:</strong> <?= htmlspecialchars($bill['meter_number']); ?><br>
      </div>
      <div class="col-md-6 text-end">
        <strong>Date:</strong> <?= $bill['created_at']; ?><br>
        <strong>Bill ID:</strong> <?= $bill['id']; ?><br>
      </div>
    </div>

    <table class="table mt-3">
      <thead><tr><th>Description</th><th class="text-end">Amount</th></tr></thead>
      <tbody>
        <tr>
          <td>Units used (<?= (int)$bill['units']; ?>)</td>
          <td class="text-end"><?= number_format($bill['amount'],2); ?></td>
        </tr>
        <tr>
          <td><strong>Total</strong></td>
          <td class="text-end"><strong><?= number_format($bill['amount'],2); ?></strong></td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
