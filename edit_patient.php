<?php
session_start();
include("config.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['message'] = "Invalid Patient ID";
    header("Location: admin.php");
    exit();
}

$id = intval($_GET['id']);

// Fetch doctor data
$check = $conn->prepare("SELECT name, mobile, address FROM users WHERE id = ? AND role = 'patient'");
$check->bind_param("i", $id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows === 0) {
    $_SESSION['message'] = "Doctor not found.";
    header("Location: admin.php");
    exit();
}

$doctor = $result->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    $update = $conn->prepare("UPDATE users SET name = ?, mobile = ?, address = ? WHERE id = ? AND role = 'patient'");
    $update->bind_param("sssi", $name, $mobile, $address, $id);

    if ($update->execute()) {
        $_SESSION['success'] = "Patient updated successfully";
        header("Location: admin.php");
        exit();
    } else {
        $_SESSION['message'] = "Error updating record: " . $conn->error;
        header("Location: admin.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Doctor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h3>Edit Doctor</h3>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($doctor['name']) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Mobile</label>
            <input type="text" name="mobile" value="<?= htmlspecialchars($doctor['mobile']) ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-control" rows="3"><?= htmlspecialchars($doctor['address']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="admin_dashboard.php" class="btn btn-secondary">Cancel</a>
    </form>
</body>
</html>