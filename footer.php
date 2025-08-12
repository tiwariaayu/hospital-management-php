        </div>
    </main>
    
    <!-- Footer -->
    <footer class="bg-dark text-light py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>Hospital Management System</h5>
                   
                </div>
                <div class="col-md-4">
                    <h6>Quick Links</h6>
                    <ul class="list-unstyled">
                        <?php if ($role === 'admin'): ?>
                            <li><a href="admin.php" class="text-light text-decoration-none">Admin Dashboard</a></li>
                            <li><a href="add_doctor.php" class="text-light text-decoration-none">Manage Doctors</a></li>
                            <li><a href="add_patient.php" class="text-light text-decoration-none">Manage Patients</a></li>
                        <?php elseif ($role === 'doctor'): ?>
                            <li><a href="doctor.php" class="text-light text-decoration-none">Doctor Dashboard</a></li>
                            <li><a href="view_appointments.php" class="text-light text-decoration-none">Appointments</a></li>
                        <?php elseif ($role === 'patient'): ?>
                            <li><a href="patient.php" class="text-light text-decoration-none">Patient Dashboard</a></li>
                            <li><a href="view_patient_appointments.php" class="text-light text-decoration-none">My Appointments</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6>Contact Info</h6>
                    <p class="mb-2"><i class="fas fa-phone"></i> +91 93284623</p>
                    <p class="mb-2"><i class="fas fa-envelope"></i> hopsital@gmail.com</p>
        
                </div>
            </div>
            <hr class="my-3">
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-0">&copy; <?php echo date('Y'); ?> Hospital Management System. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-end">
                    <p class="mb-0">Logged in as: <strong><?php echo ucfirst($role); ?></strong></p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Font Awesome for icons -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    
    <!-- Custom JavaScript -->
    <script>
    
        document.querySelector('a[href="logout.php"]').addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to logout?')) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>