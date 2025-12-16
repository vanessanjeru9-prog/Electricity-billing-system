<?php
include 'database.php';

if (!isset($_GET['id'])) {
    die("No ID Provided");
}

$id = $_GET['id'];

// Fetch the selected record
$result = mysqli_query($conn, "SELECT * FROM customers WHERE id = $id");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Record not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Customer</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; }
        .container {
            width: 40%;
            margin: 40px auto;
            background: white;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            border-radius: 8px;
        }
        input, button {
            width: 100%;
            padding: 10px;
            margin-top: 12px;
            border-radius: 5px;
            border: 1px solid #888;
        }
        button {
            background: #007bff;
            color: white;
            cursor: pointer;
        }
        button:hover {
            opacity: 0.8;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Customer Details</h2>

    <form action="update.php" method="POST">

        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

        <label>Customer Name:</label>
        <input type="text" name="customer_name" value="<?php echo $row['customer_name']; ?>" required>

        <label>Meter Number:</label>
        <input type="text" name="meter_number" value="<?php echo $row['meter_number']; ?>" required>

        <label>Units Consumed:</label>
        <input type="number" name="units_consumed" value="<?php echo $row['units_consumed']; ?>" required>

        <label>Total Amount (Ksh):</label>
        <input type="number" name="amount" value="<?php echo $row['amount']; ?>" required>

        <button type="submit">Update</button>
    </form>
</div>

</body>
</html>
