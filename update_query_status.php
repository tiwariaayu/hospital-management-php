<?php
session_start();
require_once 'config.php';

// Check if user is logged in as doctor
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    header('Location: index.php');
    exit();
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $appointment_id = isset($_POST['appointment_id']) ? intval($_POST['appointment_id']) : 0;
    $status = isset($_POST['status']) ? $_POST['status'] : '';
    $doctor_response = isset($_POST['doctor_response']) ? trim($_POST['doctor_response']) : '';
    
    // Validate inputs
    if ($appointment_id === 0 || empty($status)) {
        $_SESSION['message'] = "Error: Invalid request data.";
        header('Location: view_appointments.php');
        exit();
    }
    
    // Get doctor ID from session
    $doctor_id = $_SESSION['id'] ?? 0;
    
    // If doctor ID is not in session, try to get it from database
    if ($doctor_id === 0) {
        $mobile = $_SESSION['mobile'] ?? '';
        if (!empty($mobile)) {
            $stmt = $conn->prepare("SELECT id FROM users WHERE mobile = ? AND role = 'doctor' LIMIT 1");
            $stmt->bind_param("s", $mobile);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($row = $result->fetch_assoc()) {
                $doctor_id = $row['id'];
                $_SESSION['id'] = $doctor_id; // Store for future use
            }
            $stmt->close();
        }
    }
    
    // Verify that the appointment belongs to this doctor
    if ($doctor_id > 0) {
        $stmt = $conn->prepare("SELECT id FROM appointments WHERE id = ? AND doctor_id = ?");
        $stmt->bind_param("ii", $appointment_id, $doctor_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $_SESSION['message'] = "Error: You don't have permission to update this query.";
            header('Location: view_appointments.php');
            exit();
        }
        $stmt->close();
        
        // Update query status
        $stmt = $conn->prepare("UPDATE health_queries SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $query_id);
        
        if ($stmt->execute()) {
            $_SESSION['message'] = "Query Completed.";
        } else {
            $_SESSION['message'] = "Error updating query status: " . $stmt->error;
        }
        
        $stmt->close();
    } else {
        $_SESSION['message'] = "Error: Could not identify doctor. Please log out and log in again.";
    }
    
    header('Location: view_appointments.php');
    exit();
}

// If not a POST request, redirect to appointments page
header('Location: view_appointments.php');
exit();
?>