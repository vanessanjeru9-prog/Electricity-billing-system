<?php
require 'database.php';

$users = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html>
<head>
<title>User Roles</title>

<style>
body { background: #f0f2f5; font-family: Arial; }
.table-box {
    width: 70%; margin: 40px auto; background: #fff; padding: 20px;
    border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}
table { width: 100%; border-collapse: collapse; }
th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
a.btn { padding: 6px 12px; border-radius: 5px; color: white; text-decoration: none; }
.edit { background: #28a745; }
.delete { background: #dc3545; }
.add { background: #007bff; float: right; margin-bottom: 10px; }
</style>

</head>

<body>
<div class="table-box">

<a href="add_user.php" class="btn add">Add New User</a>

<h2>User Management</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Email</th>
        <th>Actions</th>
    </tr>

    <?php while ($u = $users->fetch_assoc()): ?>
    <tr>
        <td><?= $u['id'] ?></td>
        <td><?= $u['username'] ?></td>
        <td><?= $u['email'] ?></td>

        <td>
            <a href="edit_user.php?id=<?= $u['id'] ?>" class="btn edit">Edit</a>
            <a href="delete_user.php?id=<?= $u['id'] ?>" class="btn delete"
               onclick="return confirm('Delete this user?');">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>

</table>
</div>
</body>
</html>
