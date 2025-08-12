<?php
session_start();
include("config.php");
include 'header.php';
if ($_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Check if mobile already exists
    $check = mysqli_query($conn, "SELECT * FROM users WHERE mobile='$mobile'");
    if (mysqli_num_rows($check) > 0) {
        echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong>Oops!</strong> Mobile number already registered.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
    } else {
        $address = mysqli_real_escape_string($conn, $_POST['address']);
        $query = "INSERT INTO users (name, mobile, password, role, address) 
                  VALUES ('$name', '$mobile', '$password', 'patient', '$address')";
        if (mysqli_query($conn, $query)) {
              echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
    <strong>Success!</strong> Patient Added Successfully.
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>';;
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>
<html>

<head>
    <title>
        Add them
    </title>
    <link href="style.css" rel="Stylesheet">
</head>

<body>
    <div class="header">
        <h2 align="center">Add Patient</h2>
    </div>

    <div class="form-box active">

        <form method="POST">
            <input type="text" name="name" placeholder="Patient Name" required><br>
            <input type="text" name="mobile" placeholder="Mobile Number" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <textarea name="address" placeholder="Full Address" rows="3" required style="width: 100%; padding: 12px; margin-bottom: 20px; border-radius: 6px; border: none; background: #eee;"></textarea><br>
            <button type="submit">Add Patient</button>
        </form>
    </div>
</body>

</html>
<?php include 'footer.php'; ?>