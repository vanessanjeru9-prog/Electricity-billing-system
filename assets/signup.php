<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | Kenya Power Billing</title>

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
            background: rgba(0,0,0,0.55);
            top: 0; left: 0;
        }

        .container {
            position: relative;
            z-index: 2;
            width: 420px;
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(7px);
            border-radius: 12px;
            padding: 35px;
            text-align: center;
            color: white;
        }

        .title {
            font-size: 30px;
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
            background: #00AEEF;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 17px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn:hover {
            background: #0088c4;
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
    <div class="title">Create Account</div>

    <form action="process_signup.php" method="POST">
        <input type="text" name="full_name" class="input" placeholder="Full Name" required>
        <input type="email" name="email" class="input" placeholder="Email Address" required>
        <input type="text" name="username" class="input" placeholder="Choose Username" required>
        <input type="password" name="password" class="input" placeholder="Create Password" required>

        <button class="btn" type="submit">Sign Up</button>
    </form>

    <p style="margin-top: 15px">Already have an account?
        <a href="login.php">Login</a>
    </p>
</div>

</body>
</html>