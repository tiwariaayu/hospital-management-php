<?php
require_once 'config.php';

// Function to get all doctors
function getAllDoctors() {
    global $conn;
    $doctors = [];
    
    $query = "SELECT id, name, address FROM users WHERE role='doctor'";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $doctors[] = $row;
        }
    }
    
    return $doctors;
}
?>