<?php
session_start();
include("config.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if (isset($_GET['user_id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['user_id']);

    $check = $conn->prepare("SELECT * FROM users WHERE id = ? AND role = 'patient'");
    $check->bind_param("i", $id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows === 0) {
        $_SESSION['message'] = "Patient not found.";
        header("Location: admin.php");
        exit();
    }

    $delete = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'patient'");
    $delete->bind_param("i", $id);

    if ($delete->execute()) {
        $_SESSION['message'] = "Patient deleted successfully";
    } else {
        $_SESSION['message'] = "Error deleting Patient: " . $delete->error;
    }

    header("Location: admin.php");
    exit();
} else {
    $_SESSION['message'] = "Invalid patient ID";
    header("Location: admin.php");
    exit();
}
?>