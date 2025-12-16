<?php
    session_start();
    // Include DB connection
    include "database.php";

    // Dummy user example (replace with session data)
    $user = [
        "name" => "Jayson Sir",
        "email" => "sir9@gmail.com",
        "phone" => "0712345678",
        "role" => "Administrator",
        "profile_photo" => "upload/default.png"
    ];
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Profile & Settings - Electricity Billing System</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
        }

        .header {
            background: #003366;
            padding: 15px 30px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h2 { margin: 0; }

        .container {
            width: 90%;
            margin: 25px auto;
            display: flex;
            gap: 25px;
        }

        .sidebar {
            width: 25%;
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            height: fit-content;
        }

        .profile-photo {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            background: #ddd;
            margin: 0 auto;
            display: block;
            object-fit: cover;
        }

        .username {
            text-align: center;
            margin-top: 10px;
            font-size: 18px;
            font-weight: bold;
            color: #003366;
        }

        .user-role {
            text-align: center;
            font-size: 14px;
            color: #999;
        }

        .sidebar a {
            display: block;
            padding: 12px;
            margin-top: 10px;
            background: #003366;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            text-align: center;
        }

        .sidebar a:hover {
            background: #0055a4;
        }

        .content {
            width: 75%;
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        h3 { color: #003366; }

        label { font-weight: bold; }

        input, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0 20px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            padding: 12px 20px;
            background: #ffcc00;
            color: black;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #e6b800;
        }

        .toggle-dark {
            margin-top: 15px;
        }

        .dark-mode {
            background: #1c1c1c !important;
            color: white !important;
        }

        .dark-mode .content,
        .dark-mode .sidebar {
            background: #2a2a2a !important;
            color: white !important;
        }
    </style>

</head>
<body>

<div class="header">
    <h2>Profile & Settings</h2>
    <button onclick="toggleDarkMode()">Dark / Light Mode</button>
</div>

<div class="container">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <img src="assets/Businessman profile_bg.jpg?php echo $user['profile_photo']; ?>" class="profile-photo">

        <p class="username"><?php echo $user['name']; ?></p>
        <p class="user-role"><?php echo $user['role']; ?></p>

        <a href="#update">Update Profile</a>
        <a href="#password">Change Password</a>
        <a href="#notify">Notification Settings</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="content">
      <div style="text-align:center; margin-bottom:25px;">
    <img src="assets/Businessman profile_bg.jpg"
         alt="Profile Picture"
         style="width:130px; height:130px; border-radius:50%; object-fit:cover; border:3px solid #003366;">
    <p style="margin-top:10px; font-weight:bold; color:#003366;">
        Change Profile Picture
    </p>
</div>

        <h3 id="update">Update Profile</h3>
        <form method="POST" action="update_profile.php" enctype="multipart/form-data">

            <label>Name</label>
            <input type="text" name="name" value="<?php echo $user['name']; ?>">

            <label>Email</label>
            <input type="email" name="email" value="<?php echo $user['email']; ?>">

            <label>Phone Number</label>
            <input type="text" name="phone" value="<?php echo $user['phone']; ?>">

            <label>Profile Picture</label>
            <input type="file" name="photo">

            <button type="submit">Save Changes</button>
        </form>

        <hr>

        <h3 id="password">Change Password</h3>
        <form method="POST" action="change_password.php">
            <label>Current Password</label>
            <input type="password" name="current_password">

            <label>New Password</label>
            <input type="password" name="new_password">

            <label>Confirm Password</label>
            <input type="password" name="confirm_password">

            <button type="submit">Update Password</button>
        </form>

        <hr>

        <h3 id="notify">Notification Settings</h3>

        <form>
            <label>Email Notifications</label>
            <select>
                <option>Enabled</option>
                <option>Disabled</option>
            </select>

            <label>SMS Notifications</label>
            <select>
                <option>Enabled</option>
                <option>Disabled</option>
            </select>

            <button type="submit">Save Settings</button>
        </form>

    </div>

</div>

<script>
    function toggleDarkMode() {
        document.body.classList.toggle("dark-mode");
    }
</script>

</body>
</html>