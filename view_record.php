<?php
include 'database.php';

// Fetch all customer records
$query = mysqli_query($conn, "SELECT * FROM customers ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Records</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        h2 {
            text-align: center;
            background: #007bff;
            color: white;
            padding: 20px;
            margin: 0;
        }
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }
        th {
            background: #007bff;
            color: white;
        }
        a.button {
            padding: 8px 14px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        a.delete {
            background: #dc3545;
        }
        a.button:hover {
            opacity: 0.8;
        }
    </style>
</head>
<body>

<h2>Customer Records</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Customer Name</th>
        <th>Meter Number</th>
        <th>Units Consumed</th>
        <th>Total Amount</th>
        <th>Date Created</th>
        <th>Action</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($query)) { ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['customer_name']; ?></td>
        <td><?php echo $row['meter_number']; ?></td>
        <td><?php echo $row['units_consumed']; ?></td>
        <td>Ksh <?php echo $row['amount']; ?></td>
        <td><?php echo $row['created_at']; ?></td>
        <td>
            <a class="button" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
            <a class="button delete" href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
        </td>
    </tr>
    <?php } ?>

</table>

</body>
</html>
