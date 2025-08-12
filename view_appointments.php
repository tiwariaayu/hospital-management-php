<?php
session_start();
require_once 'config.php';

// Check if user is logged in as doctor
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    header('Location: index.php');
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

// Get appointments for this doctor
$appointments = [];
if ($doctor_id > 0) {
    $stmt = $conn->prepare("SELECT a.*, p.name as patient_name, p.mobile as patient_mobile 
                         FROM appointments a 
                         JOIN users p ON a.patient_id = p.id 
                         WHERE a.doctor_id = ? 
                         ORDER BY a.appointment_date ASC, a.appointment_time ASC");
    $stmt->bind_param("i", $doctor_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $appointments[] = $row;
    }

    $stmt->close();
}

// Get health queries for this doctor
$queries = [];
if ($doctor_id > 0) {
    $stmt = $conn->prepare("SELECT a.*, p.name as patient_name, p.mobile as patient_mobile 
                         FROM appointments a
                         JOIN users p ON a.patient_id = p.id 
                         WHERE a.doctor_id = ? AND a.status != 'completed'
                         ORDER BY a.created_at DESC");
    $stmt->bind_param("i", $doctor_id);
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

<h2>Appointments & Health Queries</h2>
<a href="doctor.php" class="btn btn-primary mb-3">Back to Dashboard</a>

<div class="row">
    <!-- Appointments Section -->
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0 text-center">Your Appointments</h4>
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
                                    <th>Patient</th>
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
                                        <td><?php echo htmlspecialchars($appointment['patient_name']); ?></td>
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
                <h4 class="mb-0 text-center">Patient Health Queries</h4>
            </div>
            <div class="card-body">
                <?php if (empty($queries)): ?>
                    <p class="text-muted">No health queries received yet.</p>
                <?php else: ?>
                    <div class="accordion" id="queriesAccordion">
                        <?php foreach ($queries as $index => $query): ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading<?php echo $index; ?>">
                                    <button class="accordion-button <?php echo ($index > 0) ? 'collapsed' : ''; ?>"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $index; ?>"
                                        aria-expanded="<?php echo ($index === 0) ? 'true' : 'false'; ?>"
                                        aria-controls="collapse<?php echo $index; ?>">
                                        <strong><?php echo htmlspecialchars($query['patient_name']); ?></strong> -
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
                                        <p><strong>Health Issue:</strong><br><?php echo nl2br(htmlspecialchars($query['health_issue'] ?? '')); ?></p>
                                        <?php if (!empty($query['doctor_response'])): ?>
                                            <p><strong>Doctor's Response:</strong><br><?php echo nl2br(htmlspecialchars($query['doctor_response'])); ?></p>
                                        <?php endif; ?>
                                        <div class="d-flex justify-content-between align-items-center mt-3">
                                            <small class="text-muted">Patient Contact:
                                                <?php echo htmlspecialchars($query['patient_mobile']); ?></small>
                                            <?php if ($query['status'] !== 'completed'): ?>
                                                <form action="update_query_status.php" method="POST" class="d-inline">
                                                    <input type="hidden" name="appointment_id" value="<?php echo $query['id']; ?>">
                                                    <input type="hidden" name="status" value="completed">
                                                    <button type="submit" class="btn btn-sm btn-success w-100">Mark as
                                                        Completed</button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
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