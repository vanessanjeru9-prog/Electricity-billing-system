<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "electricity_db");

// Validate ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>alert('Invalid customer selected!'); window.location='customers.php';</script>";
    exit();
}

$id = intval($_GET['id']);

// Fetch customer safely
$stmt = $conn->prepare("SELECT * FROM customers WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$customer = $stmt->get_result()->fetch_assoc();

if (!$customer) {
    echo "<script>alert('Customer not found!'); window.location='customers.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Customer - Kenya Power</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    body {
        background: #eef3f9;
        font-family: "Segoe UI", sans-serif;
        animation: fadeIn 0.6s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .page-header {
        font-size: 24px;
        font-weight: bold;
        color: #004f9e;
        margin-bottom: 20px;
        border-left: 5px solid #ffd200;
        padding-left: 10px;
    }

    .card-custom {
        padding: 30px;
        border-radius: 15px;
        background: white;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .btn-primary {
        background: #004f9e;
        border: none;
    }
    .btn-primary:hover {
        background: #003a74;
    }

    .btn-secondary {
        background: #ffd200;
        border: none;
        color: black;
    }
    .btn-secondary:hover {
        background: #e5be00;
        color: black;
    }

    /* Toast Notification */
    #toast {
        visibility: hidden;
        min-width: 250px;
        background-color: #004f9e;
        color: #fff;
        text-align: center;
        border-radius: 5px;
        padding: 16px;
        position: fixed;
        z-index: 999999;
        left: 50%;
        bottom: 30px;
        transform: translateX(-50%);
        font-size: 17px;
    }

    #toast.show {
        visibility: visible;
        animation: fadein 0.5s, fadeout 0.5s 2.5s;
    }

    @keyframes fadein { from { bottom: 0; opacity: 0; } to { bottom: 30px; opacity: 1; }}
    @keyframes fadeout { from { bottom: 30px; opacity: 1; } to { bottom: 0; opacity: 0; }}
</style>
</head>

<body>

<div id="toast"><i class="fa fa-check-circle"></i> Customer Updated Successfully!</div>

<div class="container mt-4">
    <div class="page-header"><i class="fa fa-user-pen"></i> Edit Customer Details</div>

    <div class="card card-custom">

        <form id="editForm" action="update_customer.php" method="POST">
            <input type="hidden" name="id" value="<?= $customer['id'] ?>">

            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" class="form-control" name="fullname" id="fullname"
                       value="<?= $customer['fullname'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Meter Number</label>
                <input type="text" class="form-control" name="meter_number" id="meter_number"
                       value="<?= $customer['meter_number'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" class="form-control" name="phone" id="phone"
                       value="<?= $customer['phone'] ?>" required pattern="[0-9]{10}">
                <small class="text-muted">Enter 10-digit number (e.g. 0712345678)</small>
            </div>

            <div class="mb-3">
                <label class="form-label">Location</label>
                <input type="text" class="form-control" name="location"
                       value="<?= $customer['location'] ?>" required>
            </div>

            <button class="btn btn-primary px-4" type="submit"><i class="fa fa-save"></i> Update</button>
            <a href="customers.php" class="btn btn-secondary px-4"><i class="fa fa-arrow-left"></i> Back</a>
        </form>

    </div>
</div>

<script>
// Warn before leaving the page
let formChanged = false;
document.querySelectorAll("input").forEach(input => {
    input.addEventListener("change", () => formChanged = true);
});

window.onbeforeunload = () => {
    if (formChanged) return "You have unsaved changes!";
};

// Success toast when redirected back
<?php if (isset($_GET['updated'])): ?>
document.getElementById("toast").classList.add("show");
<?php endif; ?>
</script>

</body>
</html>
