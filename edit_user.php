<?php
require 'database.php';

$id = $_GET['id'];
$user = $conn->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit User</title>
<style>
body { background: #eef2f7; font-family: Arial; }
.container { width: 40%; margin: 40px auto; background: #fff; padding: 25px;
    border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.1); }
input { width: 100%; padding: 10px; margin-bottom: 15px; border-radius: 5px; border: 1px solid #ccc; }
button { background: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 5px; }
</style>
</head>

<body>

<div class="container">
<h2>Edit User</h2>

<form action="update_user.php" method="POST">
    <input type="hidden" name="id" value="<?= $user['id'] ?>">

    <label>Username</label>
    <input type="text" name="username" value="<?= $user['username'] ?>" required>

    <label>Email</label>
    <input type="email" name="email" value="<?= $user['email'] ?>" required>

    <label>Password (leave blank to keep old)</label>
    <input type="password" name="password">

    <button type="submit">Save Changes</button>
</form>
</div>

</body>
</html>
