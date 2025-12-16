<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

/* DB CONNECTION */
$conn = new mysqli("localhost", "root", "", "electricity_db");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

/* AUTO CREATE TABLE IF MISSING */
$create_table = "
CREATE TABLE IF NOT EXISTS system_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    system_name VARCHAR(255) NOT NULL,
    tariff_rate DOUBLE NOT NULL DEFAULT 0,
    penalty_rate DOUBLE NOT NULL DEFAULT 0,
    standing_charge DOUBLE NOT NULL DEFAULT 0,
    sms_rate DOUBLE NOT NULL DEFAULT 0,
    primary_color VARCHAR(20) DEFAULT '#004f9e',
    secondary_color VARCHAR(20) DEFAULT '#ffd200',
    logo VARCHAR(255) DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";
$conn->query($create_table);

/* ADD DEFAULT ROW IF EMPTY */
$check = $conn->query("SELECT COUNT(*) AS total FROM system_settings")->fetch_assoc()['total'];
if ($check == 0) {
    $conn->query("
        INSERT INTO system_settings 
        (system_name, tariff_rate, penalty_rate, standing_charge, sms_rate) 
        VALUES ('Electricity Billing System',0,0,0,0)
    ");
}

/* FETCH SETTINGS */
$settings = $conn->query("SELECT * FROM system_settings LIMIT 1")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>System Settings • Kenya Power</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
:root{
    --kp-blue:#004f9e;
    --kp-yellow:#ffd200;
}
body{
    background:#eef3f9;
    font-family:Inter,"Segoe UI",Arial;
}
.settings-card{
    max-width:800px;
    margin:50px auto;
    background:#fff;
    padding:35px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,.1);
    animation:fadeIn .5s ease;
}
@keyframes fadeIn{
    from{opacity:0;transform:translateY(20px)}
    to{opacity:1;transform:translateY(0)}
}
.header-logo{
    width:120px;
    margin-bottom:10px;
}
h3{
    color:var(--kp-blue);
    font-weight:800;
}
.last-updated{
    background:var(--kp-yellow);
    padding:8px 14px;
    border-radius:20px;
    font-size:14px;
    display:inline-block;
    margin-bottom:25px;
}
label{
    font-weight:700;
    color:var(--kp-blue);
}
.form-control{
    border-radius:10px;
    padding:12px;
}
.form-control:focus{
    border-color:var(--kp-blue);
    box-shadow:0 0 0 3px rgba(0,79,158,.2);
}
.btn-save{
    background:linear-gradient(135deg,var(--kp-blue),#0066d1);
    color:#fff;
    padding:12px 35px;
    border-radius:30px;
    font-weight:800;
    font-size:16px;
    border:none;
    box-shadow:0 10px 20px rgba(0,79,158,.35);
}
.btn-save:hover{
    transform:translateY(-1px);
}
.section-title{
    font-weight:800;
    color:var(--kp-blue);
    margin:25px 0 10px;
    border-left:4px solid var(--kp-yellow);
    padding-left:10px;
}
</style>
</head>

<body>

<div class="settings-card">
    <center>
        <img src="assets/kenya power logo_bg.png" class="header-logo" alt="Kenya Power Logo">
        <h3><i class="fa fa-cogs"></i> System Settings</h3>
    </center>

    <div class="text-center">
        <span class="last-updated">
            <i class="fa fa-clock"></i>
            Last Updated: <?= htmlspecialchars($settings['updated_at'] ?? 'N/A') ?>
        </span>
    </div>

    <form action="update_settings.php" method="POST" enctype="multipart/form-data">

        <div class="section-title">General</div>

        <div class="mb-3">
            <label>System Name</label>
            <input type="text" class="form-control" name="system_name"
                   value="<?= htmlspecialchars($settings['system_name']) ?>" required>
        </div>

        <div class="section-title">Billing</div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Tariff Rate (per unit)</label>
                <input type="number" step="0.01" class="form-control" name="tariff_rate"
                       value="<?= $settings['tariff_rate'] ?>">
            </div>

            <div class="col-md-6 mb-3">
                <label>Penalty Rate (%)</label>
                <input type="number" step="0.01" class="form-control" name="penalty_rate"
                       value="<?= $settings['penalty_rate'] ?>">
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Standing Charge (KES)</label>
                <input type="number" step="0.01" class="form-control" name="standing_charge"
                       value="<?= $settings['standing_charge'] ?>">
            </div>

            <div class="col-md-6 mb-3">
                <label>SMS Rate (KES)</label>
                <input type="number" step="0.01" class="form-control" name="sms_rate"
                       value="<?= $settings['sms_rate'] ?>">
            </div>
        </div>

        <div class="section-title">Appearance</div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Primary Color</label>
                <input type="color" class="form-control form-control-color"
                       name="primary_color"
                       value="<?= htmlspecialchars($settings['primary_color']) ?>">
            </div>

            <div class="col-md-6 mb-3">
                <label>Secondary Color</label>
                <input type="color" class="form-control form-control-color"
                       name="secondary_color"
                       value="<?= htmlspecialchars($settings['secondary_color']) ?>">
            </div>
        </div>

        <div class="mb-3">
            <label>System Logo</label>
            <input type="file" class="form-control" name="logo">
            <?php if (!empty($settings['logo'])): ?>
                <small class="text-muted">Current logo: <?= htmlspecialchars($settings['logo']) ?></small>
            <?php endif; ?>
        </div>

        <center class="mt-4">
            <button class="btn-save">
                <i class="fa fa-save"></i> Save Settings
            </button>
        </center>

    </form>
</div>

</body>
</html>
