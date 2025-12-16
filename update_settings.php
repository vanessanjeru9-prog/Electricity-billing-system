<?php
// update_settings.php
// Handles updating system settings: logo, colors, sms config, rate, etc.
// Auto-creates the settings table if missing

require_once 'config.php'; // DB connection

// --- Create table automatically if missing ---
$createTableSQL = "CREATE TABLE IF NOT EXISTS system_settings (
    id INT PRIMARY KEY,
    logo VARCHAR(255) NULL,
    primary_color VARCHAR(20) NULL,
    secondary_color VARCHAR(20) NULL,
    sms_api_key VARCHAR(255) NULL,
    unit_rate DECIMAL(10,2) NULL,
    last_updated DATETIME NULL
)";
$conn->query($createTableSQL);

// Ensure row exists
$conn->query("INSERT IGNORE INTO system_settings (id) VALUES (1)");

// --- Handle form data ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Colors
    $primary_color = $_POST['primary_color'] ?? '#000000';
    $secondary_color = $_POST['secondary_color'] ?? '#FFFFFF';

    // SMS API key
    $sms_api_key = $_POST['sms_api_key'] ?? '';

    // Unit rate
    $unit_rate = $_POST['unit_rate'] ?? 0;

    // Kenya Power Logo upload
    $logoPath = null;
    if (!empty($_FILES['logo']['name'])) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir);

        $fileName = time() . '_' . basename($_FILES['logo']['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['logo']['tmp_name'], $targetPath)) {
            $logoPath = $targetPath;
        }
    }

    // Build SQL
    $sql = "UPDATE system_settings SET 
            primary_color=?, 
            secondary_color=?, 
            sms_api_key=?, 
            unit_rate=?, 
            last_updated=NOW()";

    $params = [$primary_color, $secondary_color, $sms_api_key, $unit_rate];

    if ($logoPath) {
        $sql .= ", logo=?";
        $params[] = $logoPath;
    }

    $sql .= " WHERE id=1";

    // Prepare and execute
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);

    echo "Settings updated successfully!";
}
?>