<?php
session_start();
require_once 'config.php';

// Check if user is logged in as patient
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
    header('Location: index.php');
    exit();
}

// Get patient ID from session
$patient_id = $_SESSION['id'] ?? 0;

// If patient ID is not in session, try to get it from database
if ($patient_id === 0) {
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

// Get appointments for this patient
$appointments = [];
if ($patient_id > 0) {
    $stmt = $conn->prepare("SELECT a.*, d.name as doctor_name 
                         FROM appointments a 
                         JOIN users d ON a.doctor_id = d.id 
                         WHERE a.patient_id = ? 
                         ORDER BY a.appointment_date ASC, a.appointment_time ASC");
    $stmt->bind_param("i", $patient_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $appointments[] = $row;
    }

    $stmt->close();
}

// Get health queries for this patient
$queries = [];
if ($patient_id > 0) {
    $stmt = $conn->prepare("SELECT a.*, d.name as doctor_name 
                         FROM appointments a 
                         JOIN users d ON a.doctor_id = d.id 
                         WHERE a.patient_id = ? 
                         ORDER BY a.created_at DESC");
    $stmt->bind_param("i", $patient_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $queries[] = $row;
    }

    $stmt->close();
}

// Include header
include 'header.php';
?>

        <h2>My Appointments & Health Queries</h2>
        <a href="patient.php" class="btn btn-primary mb-3">Back to Dashboard</a>

        <div class="row">
            <!-- Appointments Section -->
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Your Appointments</h4>
                    </div>
                    <div class="card-body">
                        <?php if (empty($appointments)): ?>
                            <p class="text-muted">No appointments scheduled yet.</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Time</th>
                                            <th>Doctor</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($appointments as $appointment): ?>
                                            <tr>
                                                <td><?php echo date('M d, Y', strtotime($appointment['appointment_date'])); ?>
                                                </td>
                                                <td><?php echo date('h:i A', strtotime($appointment['appointment_time'])); ?>
                                                </td>
                                                <td>Dr. <?php echo htmlspecialchars($appointment['doctor_name']); ?></td>
                                                <td>
                                                    <span
                                                        class="badge bg-<?php echo ($appointment['status'] == 'scheduled') ? 'warning' : (($appointment['status'] == 'completed') ? 'success' : 'danger'); ?>">
                                                        <?php echo ucfirst($appointment['status']); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Health Queries Section -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h4 class="mb-0">Your Health Queries</h4>
                    </div>
                    <div class="card-body">
                        <?php if (empty($queries)): ?>
                            <p class="text-muted">No health queries submitted yet.</p>
                        <?php else: ?>
                            <div class="accordion" id="queriesAccordion">
                                <?php foreach ($queries as $index => $query): ?>
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="heading<?php echo $index; ?>">
                                            <button class="accordion-button <?php echo ($index > 0) ? 'collapsed' : ''; ?>"
                                                type="button" data-bs-toggle="collapse"
                                                data-bs-target="#collapse<?php echo $index; ?>"
                                                aria-expanded="<?php echo ($index === 0) ? 'true' : 'false'; ?>"
                                                aria-controls="collapse<?php echo $index; ?>">
                                                <strong>Dr. <?php echo htmlspecialchars($query['doctor_name']); ?></strong> -
                                                <span
                                                    class="text-muted ms-2"><?php echo date('M d, Y', strtotime($query['created_at'])); ?></span>
                                                <span
                                                    class="badge bg-<?php echo ($query['status'] == 'pending') ? 'warning' : (($query['status'] == 'completed') ? 'success' : 'info'); ?> ms-2">
                                                    <?php echo ucfirst($query['status']); ?>
                                                </span>
                                            </button>
                                        </h2>
                                        <div id="collapse<?php echo $index; ?>"
                                            class="accordion-collapse collapse <?php echo ($index === 0) ? 'show' : ''; ?>"
                                            aria-labelledby="heading<?php echo $index; ?>" data-bs-parent="#queriesAccordion">
                                            <div class="accordion-body">
                                                <p><?php echo nl2br(htmlspecialchars($query['health_issue'])); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

<?php include 'footer.php'; ?>