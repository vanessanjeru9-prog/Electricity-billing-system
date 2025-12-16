<?php
session_start();
include 'database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid access!");
}

$email = trim($_POST['email']);
$password = trim($_POST['password']);

if (empty($email) || empty($password)) {
    die("Please enter both email and password.");
}

$sql = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) === 1) {

    $row = mysqli_fetch_assoc($result);

    // VERY IMPORTANT: verify hashed password
    if (password_verify($password, $row['password'])) {

        // Login success
        $_SESSION['user'] = $row['email'];
        header("Location: dashboard.php");
        exit();

    } else {
        echo "Incorrect password";
    }

} else {
    echo "No user found with that email";
}
?>
