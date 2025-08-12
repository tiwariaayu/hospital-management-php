<?php
session_start();
require_once 'config.php';

// Check if user is logged in as patient
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
    header('Location: index.php');
    exit();
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get patient ID from session
    $patient_id = $_SESSION['id'] ?? 0;
    
    // Check if patient ID exists in session
    if ($patient_id === 0) {
        // Try to get patient ID from database using mobile number
        $mobile = $_SESSION['mobile'] ?? '';
        if (!empty($mobile)) {
            $stmt = $conn->prepare("SELECT id FROM users WHERE mobile = ? AND role = 'patient' LIMIT 1");
            $stmt->bind_param("s", $mobile);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($row = $result->fetch_assoc()) {
                $patient_id = $row['id'];
                $_SESSION['id'] = $patient_id; // Store for future use
            }
            $stmt->close();
        }
    }
    
    // If still no patient ID, redirect with error
    if ($patient_id === 0) {
        $_SESSION['message'] = "Error: Could not identify patient. Please log out and log in again.";
        header('Location: patient.php');
        exit();
    }
    
    // Get form data
    $doctor_id = isset($_POST['doctor_id']) ? intval($_POST['doctor_id']) : 0;
    $health_issue = isset($_POST['health_issue']) ? trim($_POST['health_issue']) : '';
    
    // Set default appointment date and time (current date + 1 day at 10:00 AM)
    $appointment_date = date('Y-m-d', strtotime('+1 day'));
    $appointment_time = '10:00:00';
    
    // Validate inputs
    if ($doctor_id === 0) {
        $_SESSION['message'] = "Error: Please select a doctor.";
        header('Location: patient.php');
        exit();
    }
    
    if (empty($health_issue)) {
        $_SESSION['message'] = "Error: Please describe your health issue.";
        header('Location: patient.php');
        exit();
    }
    
    // Insert appointment into database
    $stmt = $conn->prepare("INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, health_issue) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iisss", $patient_id, $doctor_id, $appointment_date, $appointment_time, $health_issue);
    
    if ($stmt->execute()) {
        $_SESSION['message'] = "Appointment booked successfully for {$appointment_date} at {$appointment_time}. You can view and track your appointment status in 'My Appointments'.";
    } else {
        $_SESSION['message'] = "Error booking appointment: " . $stmt->error;
    }
    
    $stmt->close();
    header('Location: patient.php');
    exit();
}

// If not a POST request, redirect to patient dashboard
header('Location: patient.php');
exit();
?>