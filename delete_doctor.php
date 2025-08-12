<?php
session_start();
include("config.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    
    $check = $conn->query("SELECT * FROM users WHERE id = $id AND role = 'doctor'");
    if ($check->num_rows === 0) {
        $_SESSION['message'] = "Doctor not found.";
        header("Location: admin.php");
        exit();
    }
    
    // First delete related appointments
    $delete_appointments = $conn->prepare("DELETE FROM appointments WHERE doctor_id = ?");
    $delete_appointments->bind_param("i", $id);
    $delete_appointments->execute();

    // Then delete the doctor
    $delete = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'doctor'");
    $delete->bind_param("i", $id);
    
    if ($delete->execute()) {
        $_SESSION['message'] = "Doctor deleted successfully";
        header("Location: admin.php");
        exit();
    } else {
        $_SESSION['message'] = "Error deleting record: " . $conn->error;
        header("Location: admin.php");
        exit();
    }
} else {
    $_SESSION['message'] = "Invalid doctor ID";
    header("Location: admin.php");
    exit();
}


?>
