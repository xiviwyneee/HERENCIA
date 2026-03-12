<?php
session_start();
require_once '../db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: signup.php");
    exit();
}

$full_name = cleanInput($conn, $_POST['full_name']);
$username  = cleanInput($conn, $_POST['username']);
$email     = cleanInput($conn, $_POST['email']);
$phone     = cleanInput($conn, $_POST['phone']);
$password  = $_POST['password'];
$confirm   = $_POST['confirm_password'];

if (empty($full_name) || empty($username) || empty($email) || empty($password)) {
    header("Location: signup.php?error=empty");
    exit();
}

if ($password !== $confirm) {
    header("Location: signup.php?error=mismatch");
    exit();
}

if (strlen($password) < 6) {
    header("Location: signup.php?error=short");
    exit();
}

$check = mysqli_query($conn, "SELECT user_id FROM users WHERE username = '$username'");
if (mysqli_num_rows($check) > 0) {
    header("Location: signup.php?error=username");
    exit();
}

$check2 = mysqli_query($conn, "SELECT user_id FROM users WHERE email = '$email'");
if (mysqli_num_rows($check2) > 0) {
    header("Location: signup.php?error=email");
    exit();
}

$hashed_password = password_hash($password, PASSWORD_BCRYPT);

$sql = "INSERT INTO users (full_name, username, email, phone, password, role)
        VALUES ('$full_name', '$username', '$email', '$phone', '$hashed_password', 'customer')";

if (mysqli_query($conn, $sql)) {
    header("Location: login.php?success=registered");
    exit();
} else {
    header("Location: signup.php?error=failed");
    exit();
}
?>