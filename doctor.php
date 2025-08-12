<?php
require_once 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    header('Location: index.php');
    exit();
}

// Include header
include 'header.php';
?>

<div class="row mt-4">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Doctor Dashboard</h4>
            </div>
            <div class="card-body">
                <p class="lead">Here you can see your Appointments, Patient query, and Appointment </p>
                <div class="d-grid gap-2">
                    <a href="view_appointments.php" class="btn btn-primary">View Appointments & Patient Queries</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0">Profile</h4>
            </div>
            <div class="card-body text-center">
                <h5><?php echo htmlspecialchars($_SESSION['name']); ?></h5>
                <p class="text-muted fw-bold mb-0">Doctor</p>
            </div>
        </div>
    </div>
</div>
    </div>
</div>


    <?php include 'footer.php'; ?>

