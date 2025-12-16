<?php
session_start();

// ensure logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// DB connection - adjust if you use database.php or different connection
$host = "localhost"; $dbuser = "root"; $dbpass = ""; $dbname = "electricity_db";
$conn = new mysqli($host, $dbuser, $dbpass, $dbname);
if ($conn->connect_error) die("DB connection failed: " . $conn->connect_error);

// convenience
$uid = intval($_SESSION['user_id']);

// ensure required user columns exist; add if missing
$needed = [
    'fullname' => "VARCHAR(200) NULL",
    'phone' => "VARCHAR(30) NULL",
    'profile_photo' => "VARCHAR(255) NULL"
];
foreach ($needed as $col => $definition) {
    $res = $conn->query("SHOW COLUMNS FROM users LIKE '" . $conn->real_escape_string($col) . "'");
    if ($res && $res->num_rows === 0) {
        // add the column
        $conn->query("ALTER TABLE users ADD COLUMN `$col` $definition");
    }
}

// handle POST
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // sanitize inputs
    $fullname = trim($_POST['fullname'] ?? $_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if ($fullname === '') $errors[] = "Full name is required.";
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";

    // handle file upload if any
    $profilePath = null;
    if (!empty($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] !== UPLOAD_ERR_NO_FILE) {
        $f = $_FILES['profile_photo'];
        if ($f['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "Error uploading the photo.";
        } else {
            // validate type & size
            $allowed = ['image/jpeg','image/jpg','image/png','image/webp'];
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $f['tmp_name']);
            finfo_close($finfo);
            if (!in_array($mime, $allowed)) {
                $errors[] = "Allowed image types: JPG, PNG, WEBP.";
            }
            // limit size to 3MB
            if ($f['size'] > 3 * 1024 * 1024) $errors[] = "Image must be smaller than 3 MB.";

            if (empty($errors)) {
                // ensure uploads dir exists
                $uploadsDir = __DIR__ . '/uploads';
                if (!is_dir($uploadsDir)) {
                    mkdir($uploadsDir, 0755, true);
                }
                $ext = pathinfo($f['name'], PATHINFO_EXTENSION);
                $ext = $ext ? $ext : ($mime === 'image/png' ? 'png' : 'jpg');
                $newName = 'profile_' . $uid . '_' . time() . '.' . $ext;
                $destination = $uploadsDir . '/' . $newName;
                if (!move_uploaded_file($f['tmp_name'], $destination)) {
                    $errors[] = "Failed to save uploaded photo.";
                } else {
                    // store web path (relative)
                    $profilePath = 'uploads/' . $newName;
                }
            }
        }
    }

    if (empty($errors)) {
        // build dynamic update depending on available columns
        $setParts = [];
        $params = [];
        $types = '';

        // fullname
        $setParts[] = "fullname = ?";
        $params[] = $fullname;
        $types .= 's';

        // email exists? - update email column
        $setParts[] = "email = ?";
        $params[] = $email;
        $types .= 's';

        // phone
        $setParts[] = "phone = ?";
        $params[] = $phone;
        $types .= 's';

        if ($profilePath) {
            $setParts[] = "profile_photo = ?";
            $params[] = $profilePath;
            $types .= 's';
        }

        $sql = "UPDATE users SET " . implode(", ", $setParts) . " WHERE id = ?";
        $params[] = $uid;
        $types .= 'i';

        $stmt = $conn->prepare($sql);
        if ($stmt === false) {
            $errors[] = "Failed to prepare statement: " . $conn->error;
        } else {
            // bind params dynamically
            $bind_names[] = $types;
            for ($i=0; $i<count($params); $i++) {
                $bind_names[] = &$params[$i];
            }
            call_user_func_array([$stmt, 'bind_param'], $bind_names);
            $ok = $stmt->execute();
            if (!$ok) {
                $errors[] = "Failed to update profile: " . $stmt->error;
            } else {
                // update session values for UI
                $_SESSION['fullname'] = $fullname;
                $_SESSION['email'] = $email;
                if ($profilePath) $_SESSION['profile_photo'] = $profilePath;
            }
            $stmt->close();
        }
    }

    // redirect back with status
    if (empty($errors)) {
        header("Location: profile.php?updated=1");
        exit();
    } else {
        // store errors in session to show on profile page
        $_SESSION['profile_errors'] = $errors;
        header("Location: profile.php?updated=0");
        exit();
    }
} else {
    // not a POST
    header("Location: profile.php");
    exit();
}
