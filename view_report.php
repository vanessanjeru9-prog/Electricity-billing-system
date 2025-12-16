<?php
require 'database.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) die("Invalid report");

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM bills WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$bill = $stmt->get_result()->fetch_assoc();

if (!$bill) die("Report not found");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Report Details</title>
    <style>
        body {
            background: #f3f5f8;
            font-family: Poppins, Arial;
        }
        .wrap {
            width: 60%;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.15);
        }
        h2 {
            text-align: center;
            color: #222;
        }
        .line {
            margin-bottom: 12px;
            font-size: 16px;
        }
        .label {
            font-weight: bold;
            color: #444;
        }
        .pdf-btn {
            display: block;
            margin: 20px auto;
            background: #e91e63;
            padding: 12px 18px;
            width: 180px;
            text-align: center;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 15px;
        }
        .pdf-btn:hover {
            background: #c2185b;
        }
    </style>
</head>
<body>

<div class="wrap">
    <h2>Report Details</h2>

    <p class="line"><span class="label">Customer:</span> <?= $bill['customer_name']; ?></p>
    <p class="line"><span class="label">Meter Number:</span> <?= $bill['meter_number']; ?></p>
    <p class="line"><span class="label">Units Used:</span> <?= $bill['units']; ?></p>
    <p class="line"><span class="label">Amount:</span> <?= $bill['amount']; ?></p>
    <p class="line"><span class="label">Date:</span> <?= $bill['created_at']; ?></p>

    <a class="pdf-btn" href="generate_report_pdf.php?id=<?= $bill['id']; ?>">Download PDF</a>
</div>

</body>
</html>
