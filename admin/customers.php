<?php
session_start();
require_once '../db.php';

// ---- Protect this page ----
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
if ($_SESSION['role'] === 'customer') {
    header("Location: ../customer/dashboard.php");
    exit();
}
if ($_SESSION['role'] !== 'admin') {
    header("Location: dashboard.php");
    exit();
}

$success = "";
$error   = "";

if (isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];

    $check = mysqli_query($conn, "SELECT role FROM users WHERE user_id = $del_id");
    $check_row = mysqli_fetch_assoc($check);

    if ($check_row && $check_row['role'] === 'customer') {
        if (mysqli_query($conn, "DELETE FROM users WHERE user_id = $del_id AND role = 'customer'")) {
            $success = "Customer deleted successfully.";
        } else {
            $error = "Could not delete customer. They may have existing transactions.";
        }
    } else {
        $error = "Cannot delete this account.";
    }
}

$search = isset($_GET['search']) ? cleanInput($conn, $_GET['search']) : '';

$where = "WHERE role = 'customer'";
if (!empty($search)) {
    $where .= " AND (full_name LIKE '%$search%'
                  OR username  LIKE '%$search%'
                  OR email     LIKE '%$search%'
                  OR phone     LIKE '%$search%')";
}

$customers = [];
$result = mysqli_query($conn, "
    SELECT user_id, full_name, username, email, phone, created_at
    FROM users
    $where
    ORDER BY created_at DESC
");
while ($row = mysqli_fetch_assoc($result)) {
    $customers[] = $row;
}

$count_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role = 'customer'");
$count_row    = mysqli_fetch_assoc($count_result);
$count_total  = $count_row['total'];

require 'customers-view.php';
?>
