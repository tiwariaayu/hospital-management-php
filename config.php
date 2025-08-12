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

function needsInstallation() {
    try {
        // Try to connect without selecting database
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
        if ($conn->connect_error) {
            return true;
        }

        // Check if database exists
        $result = $conn->query("SHOW DATABASES LIKE '" . DB_NAME . "'");
        if ($result->num_rows == 0) {
            return true;
        }

        // Select the database
        $conn->select_db(DB_NAME);

        // Check if required tables exist
        $required_tables = ['users', 'appointments'];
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

// Check if installation is needed
if (needsInstallation()) {
    if (basename($_SERVER['PHP_SELF']) !== 'installer.php') {
        // Make sure no output has been sent
        if (!headers_sent()) {
            header('Location: installer.php');
            exit;
        } else {
            echo '<script>window.location.href = "installer.php";</script>';
            echo 'If you are not redirected, <a href="installer.php">click here</a>.';
            exit;
        }
    }
} else {
    // Only establish connection if we don't need installation
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
}
?>