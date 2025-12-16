<?php 
session_start();
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "electricity_db";

// Connect
$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Prepare & execute
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    // Verify hashed password
    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username']; 
        $_SESSION['email'] = $user['email'];
        $_SESSION['profile_photo'] = $row['profile_photo'];

        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Kenya Power Electricity System</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial;
            background: url('assets/electricity bg.jpg') no-repeat center center fixed;
            background-size: cover;
        }

        .login-box {
            width: 360px;
            background: rgba(255, 255, 255, 0.92);
            padding: 30px;
            border-radius: 12px;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            box-shadow: 0 0 20px rgba(0,0,0,0.5);
        }

        /* Logo circle glow */
        .logo-container {
            text-align: center;
            margin-bottom: 15px;
            position: relative;
        }

        .logo-container::before {
            content: "";
            width: 120px;
            height: 120px;
            background: rgba(0, 102, 204, 0.15);
            border-radius: 50%;
            position: absolute;
            top: -10px;
            left: 50%;
            transform: translateX(-50%);
            filter: blur(10px);
        }

        .logo-container img {
            width: 120px;
            height: 120px;
            z-index: 2;
            position: relative;
        }

        .login-title {
            text-align: center;
            font-size: 22px;
            margin-bottom: 20px;
            color: #0057A6; /* Kenya Power Blue */
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 13px;
            margin: 10px 0;
            border-radius: 7px;
            border: 1px solid #bbb;
            font-size: 15px;
        }

        button {
            width: 100%;
            padding: 13px;
            background: #0057A6; /* Kenya Power Blue */
            border: none;
            color: white;
            font-size: 17px;
            border-radius: 7px;
            cursor: pointer;
            margin-top: 5px;
            transition: 0.2s;
        }

        button:hover {
            background: #003f7d;
        }

        .error {
            color: red;
            text-align: center;
            margin-bottom: 12px;
            font-weight: bold;
        }

    </style>
</head>
<body>

<div class="login-box">

    <div class="logo-container">
        <img src="assets/kenya power logo_bg.png" alt="Kenya Power Logo">
    </div>

    <div class="login-title">Kenya Power Electricity Login</div>

    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit" name="login">Login</button>
    </form>

</div>

</body>
</html>