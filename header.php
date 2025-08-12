<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['role'])) {
    header('Location: index.php');
    exit();
}

$role = $_SESSION['role'];
$name = $_SESSION['name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo ucfirst($role); ?> Dashboard - Hospital Management System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <?php if ($role === 'patient'): ?>
    <script src="search_doctors.js" defer></script>
    <?php endif; ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
        .role-badge {
            font-size: 0.8rem;
            padding: 0.25rem 0.5rem;
        }
        .welcome-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
        }
        .dashboard-nav {
            background-color: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            padding: 1rem 0;
        }
    </style>
</head>
<body>
    <main>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-hospital"></i> HMS
            </a>
            
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    Welcome, 
                    <?php 
                    if ($role === 'doctor') {
                        echo 'Dr. ' . htmlspecialchars($name);
                    } elseif ($role === 'admin') {
                        echo 'Admin ' . htmlspecialchars($name);
                    } else {
                        echo htmlspecialchars($name);
                    }
                    ?>
                    <span class="badge role-badge ms-2 
                        <?php 
                        echo $role === 'admin' ? 'bg-danger' : 
                             ($role === 'doctor' ? 'bg-primary' : 'bg-success');
                        ?>">
                        <?php echo ucfirst($role); ?>
                    </span>
                </span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Role-specific Navigation -->
    <div class="dashboard-nav">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <?php if ($role === 'admin'): ?>
                        <div class="btn-group" role="group">
                            <a href="admin.php" class="btn btn-outline-secondary">Dashboard</a>
                            <a href="add_doctor.php" class="btn btn-outline-secondary">Add Doctor</a>
                            <a href="add_patient.php" class="btn btn-outline-secondary">Add Patient</a>
                        </div>
                    <?php elseif ($role === 'doctor'): ?>
                        <div class="btn-group" role="group">
                            <a href="doctor.php" class="btn btn-outline-primary">Dashboard</a>
                            <a href="view_appointments.php" class="btn btn-outline-primary">View Appointments</a>
                        </div>
                    <?php elseif ($role === 'patient'): ?>
                        <div class="btn-group" role="group">
                            <a href="patient.php" class="btn btn-outline-success">Dashboard</a>
                            <a href="view_patient_appointments.php" class="btn btn-outline-success">My Appointments</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Container -->
    <div class="container mt-4">
        
        <!-- Alert Messages -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>