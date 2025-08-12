<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
error_reporting(E_ALL);
ini_set('display_errors', 1);

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'hms');

function createDatabase() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success'>Database created successfully or already exists.</div>";
    } else {
        echo "<div class='alert alert-danger'>Error creating database: " . $conn->error . "</div>";
        return false;
    }
    $conn->close();
    return true;
}

function createTables($adminMobile, $adminPassword) {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Users table
    $sql = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        mobile VARCHAR(15) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        address TEXT,
        role ENUM('admin', 'doctor', 'patient') NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success'>Users table created successfully.</div>";
    } else {
        echo "<div class='alert alert-danger'>Error creating users table: " . $conn->error . "</div>";
        return false;
    }

    // Appointments table
    $sql = "CREATE TABLE IF NOT EXISTS appointments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        patient_id INT NOT NULL,
        doctor_id INT NOT NULL,
        health_issue TEXT NOT NULL,
        status ENUM('pending', 'accepted', 'rejected', 'completed') DEFAULT 'pending',
        appointment_date DATE NULL,
        appointment_time TIME NULL,
        doctor_response TEXT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (patient_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (doctor_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success'>Appointments table created successfully.</div>";
    } else {
        echo "<div class='alert alert-danger'>Error creating appointments table: " . $conn->error . "</div>";
        return false;
    }

    // Health Queries table
    $sql = "CREATE TABLE IF NOT EXISTS health_queries (
        id INT AUTO_INCREMENT PRIMARY KEY,
        patient_id INT NOT NULL,
        doctor_id INT NOT NULL,
        query_text TEXT NOT NULL,
        response TEXT NULL,
        status ENUM('pending', 'answered') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (patient_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (doctor_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    if ($conn->query($sql) === TRUE) {
        echo "<div class='alert alert-success'>Health Queries table created successfully.</div>";
    } else {
        echo "<div class='alert alert-danger'>Error creating health queries table: " . $conn->error . "</div>";
        return false;
    }

    // Create admin account
    $adminName = "Administrator";
    $stmt = $conn->prepare("SELECT id FROM users WHERE mobile = ? AND role = 'admin' LIMIT 1");
    $stmt->bind_param("s", $adminMobile);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        $stmt = $conn->prepare("INSERT INTO users (name, mobile, password, role) VALUES (?, ?, ?, 'admin')");
        $stmt->bind_param("sss", $adminName, $adminMobile, $adminPassword);
        if ($stmt->execute()) {
            echo "<div class='alert alert-success'>Admin account created successfully.</div>";
        } else {
            echo "<div class='alert alert-danger'>Error creating admin account: " . $stmt->error . "</div>";
        }
    }

    $conn->close();
    return true;
}

function needsInstallation() {
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
        if ($conn->connect_error) {
            return true;
        }

        $result = $conn->query("SHOW DATABASES LIKE '" . DB_NAME . "'");
        if ($result->num_rows == 0) {
            return true;
        }

        $conn->select_db(DB_NAME);
        $required_tables = ['users', 'appointments', 'health_queries'];
        foreach ($required_tables as $table) {
            $result = $conn->query("SHOW TABLES LIKE '$table'");
            if ($result->num_rows == 0) {
                return true;
            }
        }

        return false;
    } catch (Exception $e) {
        return true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hospital Management System - Installer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f5f5f5; }
        .installer-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }
        .step { margin-bottom: 20px; padding: 15px; border-radius: 5px; background-color: #f8f9fa; }
        .step-header { margin-bottom: 15px; color: #2193b0; }
    </style>
</head>
<body>
<div class="installer-container">
    <h1 class="text-center mb-4">Rudra Hospital System Setup</h1>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['install'])): ?>
        <div class="step">
            <h3 class="step-header">Installation Progress</h3>
            <?php
            $dbCreated = createDatabase();
            if ($dbCreated && isset($_POST['adminMobile']) && isset($_POST['adminPassword'])) {
                $adminMobile = $_POST['adminMobile'];
                $adminPassword = $_POST['adminPassword']; // Plain text
                $tablesCreated = createTables($adminMobile, $adminPassword);
                if ($tablesCreated) {
                    // Set up admin session
                    $_SESSION['id'] = 1; // First user is always admin
                    $_SESSION['mobile'] = $adminMobile;
                    $_SESSION['name'] = "Administrator";
                    $_SESSION['role'] = "admin";
                    
                    // Redirect to admin page
                    header("Location: admin.php");
                    exit();
                }
            }
            ?>
        </div>
    <?php else: ?>
        <?php if (needsInstallation()): ?>
            <div class="step">
                <h3 class="step-header">Welcome to the Installation Wizard</h3>
                <p>This wizard will help you set up the Rudra Hospital Management System database and initial configuration.</p>
                <form method="POST" action="installer.php">
                    <div class="mb-3">
                        <label for="adminMobile" class="form-label">Admin Mobile Number</label>
                        <input type="text" name="adminMobile" id="adminMobile" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="adminPassword" class="form-label">Admin Password</label>
                        <input type="text" name="adminPassword" id="adminPassword" class="form-control" required>
                    </div>
                    <button type="submit" name="install" class="btn btn-primary">Start Installation</button>
                </form>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                <h4>System Already Installed</h4>
                <p>The Hospital Management System is already installed and configured.</p>
                <a href="index.php" class="btn btn-primary">Go to Login Page</a>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3