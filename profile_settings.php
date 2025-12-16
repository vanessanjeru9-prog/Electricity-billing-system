<?php
// profile_settings.php
session_start();
require 'database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user_id = intval($_SESSION['user_id']);

// Fetch user
$stmt = $conn->prepare("SELECT username, email, full_name, phone, profile_photo FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
if (!$user) die("User not found.");

// Upload config
$uploadDir = __DIR__ . '/uploads';
$webUploadDir = 'uploads'; // relative path for HTML src
$maxFileSize = 2 * 1024 * 1024; // 2MB
$allowedExt = ['jpg','jpeg','png','gif'];
$allowedMime = ['image/jpeg','image/png','image/gif'];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $fullname = trim($_POST['fullname'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $name     = trim($_POST['name'] ?? '');

    // Basic validation
    if ($username === '' || $email === '') {
        $errors[] = "Username and email are required.";
    }

    // Handle file upload if present
    $newProfilePath = $user['profile_photo']; // default keep old
    if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['profile_photo'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "Upload error. Try again.";
        } elseif ($file['size'] > $maxFileSize) {
            $errors[] = "File too large (max 2MB).";
        } else {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            if (!in_array($mime, $allowedMime, true)) {
                $errors[] = "Invalid file type.";
            } else {
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                if (!in_array($ext, $allowedExt, true)) {
                    $errors[] = "Unsupported file extension.";
                } else {
                    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

                    // generate unique name
                    $newName = 'user_' . $user_id . '_' . time() . '.' . $ext;
                    $dest = $uploadDir . '/' . $newName;
                    if (!move_uploaded_file($file['tmp_name'], $dest)) {
                        $errors[] = "Failed to move uploaded file.";
                    } else {
                        // set web path relative
                        $newProfilePath = $webUploadDir . '/' . $newName;

                        // Optionally delete old photo (if exists and it's inside uploads/)
                        if (!empty($user['profile_photo'])) {
                            $old = __DIR__ . '/' . $user['profile_photo'];
                            if (file_exists($old) && strpos(realpath($old), realpath($uploadDir)) === 0) {
                                @unlink($old);
                            }
                        }
                    }
                }
            }
        }
    }

    if (empty($errors)) {
        // Update DB
        $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, fullname = ?, phone = ?, profile_photo = ?, updated_at = NOW() WHERE id = ?");
        $stmt->bind_param("sssssi", $username, $email, $fullname, $phone, $newProfilePath, $user_id);
        if ($stmt->execute()) {
            // update session keys if needed
            $_SESSION['username'] = $username;
            $_SESSION['email'] = $email;
            header("Location: profile.php?updated=1");
            exit();
        } else {
            $errors[] = "Database error: " . $stmt->error;
        }
    }
}
$photoSrc = !empty($user['profile_photo']) ? $user['profile_photo'] : '/mnt/data/D325F325-1FA5-49C3-B602-CF48B649CC3D.jpeg';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{background:#f4f6f9; font-family:Arial;}
        .card{max-width:720px; margin:40px auto; border-radius:12px;}
        .avatar { width:120px; height:120px; object-fit:cover; border-radius:50%; }
    </style>
</head>
<body>
<div class="container">
    <div class="card shadow p-4">
        <h3 class="mb-3 text-center">Edit Profile</h3>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul><?php foreach($errors as $e) echo "<li>" . htmlspecialchars($e) . "</li>"; ?></ul>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-4 text-center">
                <img src="<?= htmlspecialchars($photoSrc); ?>" alt="avatar" class="avatar mb-3">
                <p class="text-muted small">Profile picture</p>
            </div>

            <div class="col-md-8">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Full name</label>
                        <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($user['full_name']); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone']); ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Profile Photo (jpg, png, gif - max 2MB)</label>
                        <input type="file" name="profile_photo" class="form-control">
                    </div>

                    <button class="btn btn-primary w-100" type="submit">Save Changes</button>
                </form>
            </div>
        </div>

    </div>
</div>
</body>
</html>