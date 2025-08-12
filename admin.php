<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Include header
include 'header.php';
?>

        <style>
            .doctor-card {
                transition: transform 0.3s ease, box-shadow 0.3s ease;
                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
                border-radius: 8px;
            }

            .doctor-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            }
        </style>

        <h4 class="mb-3">Doctors</h4>
        <a href="add_doctor.php" class="btn btn-primary mb-4">Add Doctor</a>

        <div class="row">
            <?php
            $result = $conn->query("SELECT * FROM users WHERE role='doctor'");
            while ($row = $result->fetch_assoc()) {
                echo "
        <div class='col-md-4 mb-4'>
            <div class='card doctor-card'>
                <div class='card-body'>
                    <h5 class='card-title'>{$row['name']}</h5>
                    <p class='card-text'><strong>Mobile:</strong> {$row['mobile']}</p>
                    <a href='delete_doctor.php?id=" . urlencode($row['id']) . "' 
                       class='btn btn-danger' 
                       onclick=\"return confirm('Are you sure you want to delete this doctor?');\">
                       Delete
                    </a>
                </div>
            </div>
        </div>";
            }
            ?>
        </div>
        <style>
            .patient-card {
                transition: transform 0.3s ease, box-shadow 0.3s ease;
                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
                border-radius: 8px;
            }

            .patient-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            }
        </style>


        <h4 class="mb-3">Patients</h4>
        <a href="add_patient.php" class="btn btn-primary mb-4">Add Patient</a>

        <div class="row">
            <?php
            $result = $conn->query("SELECT * FROM users WHERE role='patient'");
            while ($row = $result->fetch_assoc()) {
                echo "
        <div class='col-md-4 mb-4'>
            <div class='card patient-card'>
                <div class='card-body'>
                    <h5 class='card-title'>{$row['name']}</h5>
                    <p class='card-text'><strong>Mobile:</strong> {$row['mobile']}</p>
                    <a href='delete_patient.php?id=" . urlencode($row['id']) . "' 
                       class='btn btn-danger' 
                       onclick=\"return confirm('Are you sure you want to delete this patient?');\">
                       Delete
                    </a>
                </div>
            </div>
        </div>";
            }
            ?>
        </div>

<?php include 'footer.php'; ?>