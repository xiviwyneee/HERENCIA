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

$error   = "";
$success = "";

if (isset($_GET['error'])) {
    if ($_GET['error'] === 'empty') {
        $error = "Please enter your email and password.";
    } elseif ($_GET['error'] === 'invalid') {
        $error = "Wrong email or password. Please try again.";
    }
}

if (isset($_GET['success']) && $_GET['success'] === 'registered') {
    $success = "Account created! You can now sign in.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Herencia Cemetery Park</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>

<div class="login-page">

    <div class="slider-side d-none d-md-flex">

        <div class="slide-logo">
            <div class="slide-logo-text">
                <span class="slide-logo-name">HERENCIA</span>
                <span class="slide-logo-sub">Cemetery Park</span>
            </div>
        </div>

        <div class="slide active">
            <img src="../assets/images/slide-land.png" alt="Land Cemetery" class="slide-bg">
            <div class="slide-overlay"></div>
            <div class="slide-content">
                <h2 class="slide-title">Serene Grounds<br><em>for Eternal Rest</em></h2>
            </div>
        </div>

        <div class="slide">
            <img src="../assets/images/slide-col.png" alt="Columbarium" class="slide-bg">
            <div class="slide-overlay"></div>
            <div class="slide-content">
                <h2 class="slide-title">A Place of<br><em>Honor & Memory</em></h2>
            </div>
        </div>

        <div class="slide">
            <img src="../assets/images/slide-chapel.png" alt="Garden Chapel" class="slide-bg">
            <div class="slide-overlay"></div>
            <div class="slide-content">
                <h2 class="slide-title">Gather, Reflect,<br><em>& Find Peace</em></h2>
            </div>
        </div>

        <div class="slide-dots">
            <div class="dot active" onclick="goToSlide(0)"></div>
            <div class="dot" onclick="goToSlide(1)"></div>
            <div class="dot" onclick="goToSlide(2)"></div>
        </div>

    </div>

    <div class="form-side">
        <div class="form-box">

            <div class="logo-area">
                <img src="../assets/images/logo-horizontal.png" alt="Herencia Cemetery Park" class="form-logo">
            </div>

            <p class="form-subtext">Sign in to your account to continue</p>

            <?php if ($error): ?>
            <div class="error-msg">
                <i class="fa fa-circle-exclamation"></i>
                <?= $error ?>
            </div>
            <?php endif; ?>

            <?php if ($success): ?>
            <div class="success-msg">
                <i class="fa fa-circle-check"></i>
                <?= $success ?>
            </div>
            <?php endif; ?>

            <form action="login-process.php" method="POST">

                <div class="field">
                    <label>Email</label>
                    <div class="field-wrap">
                        <i class="fa fa-envelope field-icon"></i>
                        <input
                            type="email"
                            name="email"
                            placeholder="Enter your email"
                            required
                            autofocus>
                    </div>
                </div>

                <div class="field">
                    <label>Password</label>
                    <div class="field-wrap">
                        <i class="fa fa-lock field-icon"></i>
                        <input
                            type="password"
                            name="password"
                            id="passwordInput"
                            placeholder="Enter your password"
                            required>
                        <button type="button" class="toggle-pass" onclick="togglePassword()">
                            <i class="fa fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    Sign In
                </button>

            </form>

            <div class="or-divider">
                <div class="line"></div>
                <span>or</span>
                <div class="line"></div>
            </div>

            <p class="signup-link">
                Don't have an account?
                <a href="signup.php">Sign Up</a>
            </p>

        </div>
    </div>



</div>



<script src="../assets/js/login.js"></script>

</body>
</html>
