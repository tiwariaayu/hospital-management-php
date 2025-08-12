<?php
require_once 'config.php';
require_once 'get_doctors.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
    header('Location: index.php');
    exit();
}

// Get all doctors
$doctors = getAllDoctors();

// Include header
include 'header.php';
?>

        <div class="row mt-4">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">Patient Dashboard</h4>
                    </div>
                    <div class="card-body">
                        <p class="lead">Here you can add Health Query , Book appointments, and history.</p>
                        <div class="d-grid gap-2">
                            <a href="view_patient_appointments.php" class="btn btn-success">View My Appointments &
                                Health Queries</a>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h4 class="mb-0">Profile</h4>
                    </div>
                    <div class="card-body text-center">

                        <h5><?php echo htmlspecialchars($_SESSION['name']); ?></h5>
                        <p class="text-muted">Patient</p>
                    </div>
                </div>
            </div>
            <div class="row mb-4">
                <div class="col-12">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" id="doctorSearch" placeholder="Search doctors by name..." onkeyup="searchDoctors()">
                    </div>
                </div>
            </div>
            <div class="row doctors-container" style="max-height: 600px; overflow-y: auto;">
                <?php if (empty($doctors)): ?>
                    <div class="col-12">
                        <div class="alert alert-info">
                            No doctors are available at the moment. Please check back later.
                        </div>
                    </div>
                <?php else: ?>
                    <?php foreach ($doctors as $doctor): ?>
                        <div class="col-lg-4 col-md-6 mb-4 doctor-card">
                            <div class="card h-100">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="card-title text-center mb-0 doctor-name">Dr. <?php echo htmlspecialchars($doctor['name']); ?></h5>
                                </div>
                                <div class="card-body">
                                    <?php if (!empty($doctor['address'])): ?>
                                    <div class="mb-3">
                                        <i class="fas fa-map-marker-alt text-danger"></i>
                                        <small class="text-muted"><?php echo htmlspecialchars($doctor['address']); ?></small>
                                    </div>
                                    <?php endif; ?>
                                    <form action="book_appointment.php" method="POST">
                                        <input type="hidden" name="doctor_id" value="<?php echo $doctor['id']; ?>">
                                        <div class="mb-3">
                                            <label for="health_issue_<?php echo $doctor['id']; ?>" class="form-label">ENTER YOUR
                                                HEALTH ISSUES</label>
                                            <textarea class="form-control" id="health_issue_<?php echo $doctor['id']; ?>"
                                                name="health_issue" rows="3" required></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-outline-success w-100">Book Appointment</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

<?php include 'footer.php'; ?>