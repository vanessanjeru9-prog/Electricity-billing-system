<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | Kenya Power Billing</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: "Poppins", sans-serif;
            background: url('assets/electricity\ bg.jpg') no-repeat center center/cover;
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .overlay {
            position: absolute;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.6);
            top: 0; left: 0;
        }

        .container {
            position: relative;
            z-index: 2;
            width: 420px;
            background: rgba(255,255,255,0.14);
            backdrop-filter: blur(8px);
            border-radius: 12px;
            padding: 35px;
            text-align: center;
            color: white;
        }

        .title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .input {
            width: 100%;
            padding: 12px;
            margin-top: 12px;
            border-radius: 8px;
            border: none;
            outline: none;
        }

        .btn {
            width: 100%;
            padding: 12px;
            margin-top: 18px;
            background: #FFA726;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 17px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn:hover {
            background: #fb8c00;
        }

        a {
            color: #00AEEF;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }

    </style>
</head>

<body>

<div class="overlay"></div>

<div class="container">
    <div class="title">Forgot Password?</div>

    <p>Enter your email and we will send reset instructions.</p>

    <form action="reset_link.php" method="POST">
        <input type="email" name="email" class="input" placeholder="Enter Your Email" required>
        <button class="btn" type="submit">Send Reset Link</button>
    </form>

    <p style="margin-top: 15px">
        <a href="login.php">Back to Login</a>
    </p>
</div>

</body>
</html>