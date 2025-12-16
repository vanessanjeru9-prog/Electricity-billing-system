<?php
require 'database.php';
?>

<!DOCTYPE html>
<html>
<head>
<title>Add User</title>
<style>
body { background: #eef2f7; font-family: Arial; }
.container { width: 40%; margin: 40px auto; background: #fff; padding: 25px;
    border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.1); }
input { width: 100%; padding: 10px; margin-bottom: 15px; border-radius: 5px; border: 1px solid #ccc; }
button { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; }
</style>
</head>

<body>

<div class="container">
<h2>Add New User</h2>

<form action="save_user.php" method="POST">
    <label>Username</label>
    <input type="text" name="username" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit">Create User</button>
</form>
</div>

</body>
</html>
