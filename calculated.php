<?php
// Get values from URL
$name   = isset($_GET['name']) ? $_GET['name'] : '';
$meter  = isset($_GET['meter']) ? $_GET['meter'] : '';
$units  = isset($_GET['units']) ? $_GET['units'] : '';
$amount = isset($_GET['amount']) ? $_GET['amount'] : '';
$date   = date("Y-m-d H:i:s");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bill Summary</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f3;
            margin: 0;
            padding: 40px;
        }

        .container {
            width: 500px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 0 12px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }

        .info-box {
            margin-bottom: 15px;
            padding: 10px;
            background: #f7f7f7;
            border-radius: 6px;
            border-left: 4px solid #4285f4;
        }

        .info-label {
            font-weight: bold;
            color: #444;
        }

        .amount {
            font-size: 15px;
            font-weight: bold;
            color: #28a745;
        }

        a.button {
            display: block;
            text-align: center;
            background: #007bff;
            color: white;
            padding: 12px;
            border-radius: 8px;
            margin-top: 20px;
            text-decoration: none;
            font-size: 16px;
        }

        a.button:hover {
            background: #0056b3;
        }

        .home-btn {
            background: #6c757d;
        }
        .home-btn:hover {
            background: #5a6268;
        }

    </style>
</head>

<body>

<div class="container">
    <h2>Electricity Bill Summary</h2>

    <div class="info-box">
        <span class="info-label">Customer_name:</span> <?= htmlspecialchars($name) ?>
    </div>

    <div class="info-box">
        <span class="info-label">Meter_number:</span> <?= htmlspecialchars($meter) ?>
    </div>

    <div class="info-box">
        <span class="info-label">units_consumed:</span> <?= htmlspecialchars($units) ?> kWh
    </div>

    <div class="info-box amount">
        Total Amount: KES <?= htmlspecialchars($amount) ?>
    </div>

    <div class="info-box">
        <span class="info-label">Date Generated:</span> <?= $date ?>
    </div>

    <a class="button" href="view_record.php">View All Records</a>
    <a class="button home-btn" href="index.php">Generate Another Bill</a>

</div>

</body>
</html>
