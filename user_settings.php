<?php
// user_settings.php - admin view to manage users
session_start();
require 'database.php';

// TODO: add permission check (only admin)
$users = $conn->query("SELECT id, username, email, fullname, phone, name, profile_photo, created_at FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style> body{background:#f4f6f9;} .card{max-width:1100px;margin:30px auto;} .avatar{width:48px;height:48px;object-fit:cover;border-radius:50%;} </style>
</head>
<body>
<div class="container">
    <div class="card shadow p-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">User Management</h4>
            <a href="add_user.php" class="btn btn-success">+ Add User</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th></th>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Full name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($u = $users->fetch_assoc()): ?>
                    <tr>
                        <td><img src="<?= htmlspecialchars($u['profile_photo'] ?: '/mnt/data/D325F325-1FA5-49C3-B602-CF48B649CC3D.jpeg'); ?>" class="avatar"></td>
                        <td><?= $u['id']; ?></td>
                        <td><?= htmlspecialchars($u['username']); ?></td>
                        <td><?= htmlspecialchars($u['fullname']); ?></td>
                        <td><?= htmlspecialchars($u['email']); ?></td>
                        <td><?= htmlspecialchars($u['phone']); ?></td>
                        <td><?= htmlspecialchars($u['created_at']); ?></td>
                        <td>
                            <a href="profile_settings.php?id=<?= $u['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="delete_user.php?id=<?= $u['id']; ?>" onclick="return confirm('Delete user?');" class="btn btn-sm btn-danger">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>
</body>
</html>