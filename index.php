<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Management System</title>
    <link href="style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>

<body>
    <div class="header">
        <h1 align="center">Rudra Hospital <i class="fas fa-hospital"></i></h1>
    </div>

    <?php
    $active_form = isset($_SESSION['active_form']) ? $_SESSION['active_form'] : 'login';
    ?>

    <div class="form-box <?php echo ($active_form == 'login') ? 'active' : ''; ?>" id="login-form">
        <form action="login_register.php" method="post">
            <h2>
                <i class="fas fa-sign-in-alt"></i> Login
            </h2>

            <?php if (isset($_SESSION['login_error'])): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $_SESSION['login_error']; ?>
                </div>
                <?php unset($_SESSION['login_error']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['register_success'])): ?>
                <div class="success-message">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $_SESSION['register_success']; ?>
                </div>
                <?php unset($_SESSION['register_success']); ?>
            <?php endif; ?>

            <div class="input-group mb-3">
                <span class="input-group-text">
                    <i class="fas fa-phone"></i>
                </span>
                <input type="text" name="mobile" class="form-control" placeholder="Enter Your Mobile Number" required>
            </div>

            <div class="input-group mb-4">
                <span class="input-group-text">
                    <i class="fas fa-lock"></i>
                </span>
                <input type="password" name="password" class="form-control" placeholder="Enter Your Password" required>
            </div>

            <button type="submit" name="login" class="btn-login">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
            
            <p>Don't have an account? <a href="#" onclick="showForm('register-form')">Register</a></p>
        </form>
    </div>


    <div class="form-box <?php echo ($active_form == 'register') ? 'active' : ''; ?>" id="register-form">
        <form action="login_register.php" method="post">
            <h2 align="center" style="font-size: 50px;">Register</h2>

            <?php if (isset($_SESSION['register_error'])): ?>
                <div class="error-message"><?php echo $_SESSION['register_error']; ?></div>
                <?php unset($_SESSION['register_error']); ?>
            <?php endif; ?>

            <div class="input-group mb-3">
                <span class="input-group-text"><i class="fas fa-user"></i></span>
                <input type="text" name="name" class="form-control" placeholder="Enter Your Name" required>
            </div>

            <div class="input-group mb-3">
                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                <input type="number" name="mobile" class="form-control" placeholder="Enter Your Mobile Number" required>
            </div>

            <div class="input-group mb-3">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input type="password" name="password" class="form-control" placeholder="Enter Your Password" required>
            </div>
            <div class="input-group mb-3">
                <span class="input-group-text"><i class="fas fa-home"></i></span>
                <input type="text" name="address" class="form-control" placeholder="Enter Your Address" required>
            </div>

            <div class="role-selection mb-4">
                <label class="form-label">Select Role:</label>
                <select name="role" class="form-select" required>
                    <option value="" disabled selected>Choose your role</option>
                    <option value="doctor">Doctor</option>
                    <option value="patient">Patient</option>
                </select>
            </div>

            <button type="submit" name="register" class="btn-register">
                <i class="fas fa-user-plus"></i> Register
            </button><br>
            <p>Already have an account? <a href="#" onclick="showForm('login-form')">Login</a></p>
        </form>
    </div>
    <script src="script.js"></script>
    <script>
        // Show appropriate form on page load based on session or default to login
        window.onload = function () {
            // Check if there's an active form in session storage
            var activeForm = sessionStorage.getItem('activeForm');

            // If PHP session has an active form, use that
            <?php if (isset($_SESSION['active_form'])): ?>
                showForm('<?php echo $_SESSION["active_form"]; ?>-form');
            <?php else: ?>
                // Otherwise use session storage or default to login
                showForm(activeForm ? activeForm + '-form' : 'login-form');
            <?php endif; ?>
        };
    </script>

</body>

</html>