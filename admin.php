<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

include 'header.php';
?>
<!-- DataTables Bootstrap 5 -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="container mt-4">

    <?php
    if (isset($_SESSION['success'])) {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> ' . htmlspecialchars($_SESSION['success']) . '
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
        unset($_SESSION['success']);
    }
    ?>

    <!-- Doctors Section -->
    <div class="row align-items-center mb-2">
        <div class="col">
            <h4 class="fa-solid fa-user-doctor"> Doctors</h4>
        </div>
        <div class="col-auto">
            <a href="add_doctor.php" class="btn btn-primary">Add Doctor</a>
        </div>
    </div>

    <div class="table-responsive mb-4">
        <table id="doctorTable" class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Mobile</th>
                    <th>Address</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conn->query("SELECT * FROM users WHERE role='doctor'");
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>{$row['name']}</td>
                            <td>{$row['mobile']}</td>
                            <td>" . (!empty($row['address']) ? $row['address'] : '-') . "</td>
                            <td>
                                <a href='edit_doctor.php?id={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                                <a href='delete_doctor.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Are you sure you want to delete this doctor?');\">Delete</a>
                            </td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Patients Section -->
    <div class="row align-items-center mb-2">
        <div class="col">
            <h4 class="fa-solid fa-user"> Patients</h4>
        </div>
        <div class="col-auto">
            <a href="add_patient.php" class="btn btn-primary">Add Patient</a>
        </div>
    </div>

    <div class="table-responsive mb-4">
        <table id="patientTable" class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Mobile</th>
                    <th>Address</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conn->query("SELECT * FROM users WHERE role='patient'");
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>{$row['name']}</td>
                            <td>{$row['mobile']}</td>
                            <td>" . (!empty($row['address']) ? $row['address'] : '-') . "</td>
                            <td>
                                <a href='edit_patient.php?id={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
                                <a href='delete_patient.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Are you sure you want to delete this patient?');\">Delete</a>
                            </td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- jQuery + DataTables -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function () {
        $('#doctorTable').DataTable({
            pageLength: 5,
            lengthChange: false
        });
        $('#patientTable').DataTable({
            pageLength: 5,
            lengthChange: false
        });
    });
</script>

<?php include 'footer.php'; ?>