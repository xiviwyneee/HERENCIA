<?php
session_start();
require_once '../db.php';

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'customer') {
        header("Location: ../customer/dashboard.php");
    } else {
        header("Location: ../admin/dashboard.php");
    }
    exit();
}

$error = "";
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'empty':    $error = "Please fill in all required fields."; break;
        case 'mismatch': $error = "Passwords do not match. Please try again."; break;
        case 'short':    $error = "Password must be at least 6 characters."; break;
        case 'username': $error = "That username is already taken. Please choose another."; break;
        case 'email':    $error = "That email is already registered. Try logging in."; break;
        case 'failed':   $error = "Something went wrong. Please try again."; break;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up — Herencia Cemetery Park</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/signup.css">
</head>
<body>

<div class="signup-page">

    <div class="form-side">
        <div class="form-box">

            <div class="logo-area">
                <img src="../assets/images/logo-horizontal.png" alt="Herencia Cemetery Park" class="form-logo">
            </div>

            <p class="form-subtext">Create your account to get started</p>

            <?php if ($error): ?>
            <div class="error-msg">
                <i class="fa fa-circle-exclamation"></i>
                <?= $error ?>
            </div>
            <?php endif; ?>

            <form action="signup-process.php" method="POST">

                <div class="field">
                    <label>Full Name</label>
                    <div class="field-wrap">
                        <i class="fa fa-user field-icon"></i>
                        <input type="text" name="full_name" placeholder="Enter your full name" required autofocus>
                    </div>
                </div>

                <div class="field-row">
                    <div class="field">
                        <label>Username</label>
                        <div class="field-wrap">
                            <i class="fa fa-at field-icon"></i>
                            <input type="text" name="username" placeholder="Choose a username" required>
                        </div>
                    </div>
                    <div class="field">
                        <label>Phone</label>
                        <div class="field-wrap">
                            <i class="fa fa-phone field-icon"></i>
                            <input type="text" name="phone" placeholder="e.g. 09171234567">
                        </div>
                    </div>
                </div>

                <div class="field">
                    <label>Email</label>
                    <div class="field-wrap">
                        <i class="fa fa-envelope field-icon"></i>
                        <input type="email" name="email" placeholder="Enter your email address" required>
                    </div>
                </div>

                <div class="field">
                    <label>Password</label>
                    <div class="field-wrap">
                        <i class="fa fa-lock field-icon"></i>
                        <input type="password" name="password" id="passwordInput" placeholder="At least 6 characters" required>
                        <button type="button" class="toggle-pass" onclick="togglePassword('passwordInput', 'eyeIcon1')">
                            <i class="fa fa-eye" id="eyeIcon1"></i>
                        </button>
                    </div>
                </div>

                <div class="field">
                    <label>Confirm Password</label>
                    <div class="field-wrap">
                        <i class="fa fa-lock field-icon"></i>
                        <input type="password" name="confirm_password" id="confirmInput" placeholder="Re-enter your password" required>
                        <button type="button" class="toggle-pass" onclick="togglePassword('confirmInput', 'eyeIcon2')">
                            <i class="fa fa-eye" id="eyeIcon2"></i>
                        </button>
                    </div>
                </div>


                <button type="submit" class="btn-signup">Create Account</button>

            </form>

            <div class="or-divider">
                <div class="line"></div>
                <span>or</span>
                <div class="line"></div>
            </div>

            <p class="login-link">
                Already have an account?
                <a href="login.php">Sign in</a>
            </p>

        </div>
    </div>

    <div class="image-side d-none d-md-block">
        <img src="../assets/images/signup-img.png" alt="Herencia Cemetery" class="bg-img">
        <div class="img-overlay"></div>
        <div class="image-logo">
            <div class="slide-logo-text">
                <span class="slide-logo-name">HERENCIA</span>
                <span class="slide-logo-sub">Cemetery Park</span>
            </div>
        </div>
        <div class="image-text">
            <h2>Join Our<br><em>Memorial Family</em></h2>
        </div>
    </div>

</div>

<script src="../assets/js/signup.js"></script>

</body>
</html>
