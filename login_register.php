<?php
session_start();
require_once 'config.php';   // your DB credentials

// REGISTER 
if (isset($_POST['register'])) {
    $name     = $_POST['name'];
    $mobile   = $_POST['mobile'];
    $password = $_POST['password'];    
    $role     = $_POST['role'];
    $address  = $_POST['address']; // New field for address

    //  Check if mobile is already taken 
    $check_query = "SELECT * FROM users WHERE mobile='$mobile'";
    $result      = $conn->query($check_query);

    if ($result->num_rows > 0) {
        $_SESSION['register_error'] = "Mobile number already registered. Please use a different number.";
        $_SESSION['active_form']   = 'register';
        header("Location: index.php");
        exit();
    }

    
    $query = "INSERT INTO users (name, mobile, password, role, address)
              VALUES ('$name', '$mobile', '$password', '$role', '$address')";

    if ($conn->query($query)) {
        $_SESSION['register_success'] = "Registration successful! Please login.";
        $_SESSION['active_form']     = 'login';
        header("Location: index.php");
        exit();
    } else {
        $_SESSION['register_error'] = "Registration failed: " . $conn->error;
        $_SESSION['active_form']    = 'register';
        header("Location: index.php");
        exit();
    }
}
// login block
if (isset($_POST['login'])) {
    $mobile   = $_POST['mobile'];
    $password = $_POST['password'];          // plain‑text

    
    $sql = "SELECT * FROM users WHERE mobile='$mobile'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if ($password === $user['password']) {
           
            $_SESSION['id'] = $user['id'];
            $_SESSION['mobile'] = $user['mobile'];
            $_SESSION['name']   = $user['name'];
            $_SESSION['role']   = $user['role'];

           
            if ($user['role'] == 'admin') {
                header("Location: admin.php");
            } elseif ($user['role'] == 'doctor') {
                header("Location: doctor.php");
            } else {            // patient
                header("Location: patient.php");
            }
            exit();
        }
    }

    /* 3.  Login failed */
    $_SESSION['login_error']   = 'Invalid mobile or password';
    $_SESSION['active_form']   = 'login';
    header("Location: index.php");
    exit();
}
?>
