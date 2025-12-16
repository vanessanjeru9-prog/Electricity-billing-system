<?php
include 'database.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Electricity Billing System</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 40%;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        input[type=text], input[type=number] {
            width: 95%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #999;
        }
        button {
            padding: 12px 20px;
            background: #007bff;
            border: none;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }
        button:hover {
            background: #0056b3;
        }
        .link {
            margin-top: 15px;
            text-align: center;
        }
        .link a {
            text-decoration: none;
            color: #007bff;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Customer Electricity Billing</h2>

    <form action="process.php" method="POST">
        <label>Customer Name:</label>
        <input type="text" name="customer_name" required>

        <label>Meter Number:</label>
        <input type="text" name="meter_number" required>

        <label>Units Consumed:</label>
        <input type="number" name="units" required>

        <button type="submit">Calculate Bill</button>
    </form>

    <div class="link">
        <a href="record.php">View Records</a>
    </div>
</div>

</body>
</html>
