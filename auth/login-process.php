<?php
session_start();
require_once '../db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit();
}

$email    = cleanInput($conn, $_POST['email']);
$password = $_POST['password'];

if (empty($email) || empty($password)) {
    header("Location: login.php?error=empty");
    exit();
}
$sql    = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
$result = mysqli_query($conn, $sql);
$user   = mysqli_fetch_assoc($result);

if ($user && password_verify($password, $user['password'])) {

    $_SESSION['user_id']   = $user['user_id'];
    $_SESSION['user_name'] = $user['full_name'];
    $_SESSION['username']  = $user['username'];
    $_SESSION['role']      = $user['role'];

    if ($user['role'] === 'customer') {
        header("Location: ../customer/dashboard.php");
    } else {
        header("Location: ../admin/dashboard.php");
    }
    exit();

} else {
    header("Location: login.php?error=invalid");
    exit();
}
?>