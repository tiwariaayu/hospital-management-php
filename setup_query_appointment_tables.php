<?php
session_start();
require_once 'config.php';

// Comment out admin check for initial setup
// if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
//     header("Location: index.php");
//     exit();
// }

// SQL to create health_queries table
$sql_queries = "CREATE TABLE IF NOT EXISTS health_queries (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    patient_id INT(11) NOT NULL,
    doctor_id INT(11) NOT NULL,
    query_text TEXT NOT NULL,
    status ENUM('pending', 'reviewed', 'resolved') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES users(user_id) ON DELETE CASCADE
)";

// SQL to create appointments table
$sql_appointments = "CREATE TABLE IF NOT EXISTS appointments (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    patient_id INT(11) NOT NULL,
    doctor_id INT(11) NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    health_issue TEXT,
    status ENUM('scheduled', 'completed', 'cancelled') DEFAULT 'scheduled',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES users(user_id) ON DELETE CASCADE
)";

// Execute the SQL statements
$success = true;
$error_message = "";

// Create health_queries table
if ($conn->query($sql_queries) !== TRUE) {
    $success = false;
    $error_message .= "Error creating health_queries table: " . $conn->error . "<br>";
}

// Create appointments table
if ($conn->query($sql_appointments) !== TRUE) {
    $success = false;
    $error_message .= "Error creating appointments table: " . $conn->error . "<br>";
}

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Setup Query and Appointment Tables</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2>Database Setup for Health Queries and Appointments</h2>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <h4>Success!</h4>
                <p>The health_queries and appointments tables have been created successfully.</p>
            </div>
        <?php else: ?>
            <div class="alert alert-danger">
                <h4>Error!</h4>
                <p><?php echo $error_message; ?></p>
            </div>
        <?php endif; ?>
        
        <div class="mt-4">
            <a href="admin.php" class="btn btn-primary">Return to Admin Dashboard</a>
        </div>
    </div>
</body>
</html>