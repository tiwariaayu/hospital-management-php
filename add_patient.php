<?php
session_start();
include("config.php");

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
        echo "Mobile number already registered.";
    } else {
        $query = "INSERT INTO users (name, mobile, password, role) 
                  VALUES ('$name', '$mobile', '$password', 'patient')";
        if (mysqli_query($conn, $query)) {
            echo "Patient added successfully.";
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
            <button type="submit">Add Patient</button>
        </form>
    </div>
</body>

</html>