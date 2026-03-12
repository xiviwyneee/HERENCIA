<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit(); }
if ($_SESSION['role'] === 'customer') { header("Location: ../customer/dashboard.php"); exit(); }
$is_staff = ($_SESSION['role'] === 'staff');

$success = "";
$error   = "";
$current_user = (int)$_SESSION['user_id'];

if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $transc_id      = (int)$_POST['transc_id'];
    $amount         = cleanInput($conn, $_POST['amount']);
    $payment_method = cleanInput($conn, $_POST['payment_method']);
    $gcash_ref      = cleanInput($conn, $_POST['gcash_ref'] ?? '');
    $payment_date   = cleanInput($conn, $_POST['payment_date']);

    if (empty($transc_id) || empty($amount) || empty($payment_date)) {
        $error = "Transaction, amount, and date are required.";
    } elseif ($payment_method === 'gcash' && empty($gcash_ref)) {
        $error = "GCash reference number is required for GCash payments.";
    } else {
        $gcash_val = ($payment_method === 'gcash' && !empty($gcash_ref))
                     ? "'" . $gcash_ref . "'" : 'NULL';

        $sql = "INSERT INTO payments (transc_id, amount, payment_method, gcash_ref, payment_date, received_by)
                VALUES ($transc_id, '$amount', '$payment_method', $gcash_val, '$payment_date', $current_user)";

        if (mysqli_query($conn, $sql)) {
            updateTransactionStatus($conn, $transc_id);
            $success = "Payment recorded successfully!";
        } else {
            $error = "Could not record payment: " . mysqli_error($conn);
        }
    }
}

if (isset($_POST['action']) && $_POST['action'] === 'edit') {
    $payment_id     = (int)$_POST['payment_id'];
    $transc_id      = (int)$_POST['transc_id'];
    $amount         = cleanInput($conn, $_POST['amount']);
    $payment_method = cleanInput($conn, $_POST['payment_method']);
    $gcash_ref      = cleanInput($conn, $_POST['gcash_ref'] ?? '');
    $payment_date   = cleanInput($conn, $_POST['payment_date']);

    if ($payment_method === 'gcash' && empty($gcash_ref)) {
        $error = "GCash reference number is required for GCash payments.";
    } else {
        $gcash_val = ($payment_method === 'gcash' && !empty($gcash_ref))
                     ? "'" . $gcash_ref . "'" : 'NULL';

        $sql = "UPDATE payments SET
                    amount         = '$amount',
                    payment_method = '$payment_method',
                    gcash_ref      = $gcash_val,
                    payment_date   = '$payment_date'
                WHERE payment_id = $payment_id";

        if (mysqli_query($conn, $sql)) {
            updateTransactionStatus($conn, $transc_id);
            $success = "Payment updated successfully!";
        } else {
            $error = "Could not update payment: " . mysqli_error($conn);
        }
    }
}

if (!$is_staff && isset($_GET['delete'])) {
    $payment_id = (int)$_GET['delete'];

    $pr = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT transc_id FROM payments WHERE payment_id = $payment_id"));
    $linked_transc = $pr ? (int)$pr['transc_id'] : null;

    if (mysqli_query($conn, "DELETE FROM payments WHERE payment_id = $payment_id")) {
        if ($linked_transc) updateTransactionStatus($conn, $linked_transc);
        $success = "Payment deleted successfully!";
    } else {
        $error = "Could not delete payment.";
    }
}

function updateTransactionStatus($conn, $transc_id) {
    $tr = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT total_amount, space_id, burial_type FROM transactions WHERE transc_id = $transc_id"));
    if (!$tr) return;

    $total   = (float)$tr['total_amount'];
    $space_id = (int)$tr['space_id'];

    $pr = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT COALESCE(SUM(amount), 0) AS paid FROM payments WHERE transc_id = $transc_id"));
    $paid = (float)$pr['paid'];

    if ($paid <= 0)          $new_status = 'pending';
    elseif ($paid >= $total) $new_status = 'paid';
    else                     $new_status = 'partial';

    mysqli_query($conn, "UPDATE transactions SET
        amount_paid    = '$paid',
        payment_status = '$new_status'
        WHERE transc_id = $transc_id");

    if ($new_status === 'paid') {
        mysqli_query($conn, "UPDATE burial_spaces SET status = 'occupied' WHERE space_id = $space_id");
    } else {
        mysqli_query($conn, "UPDATE burial_spaces SET status = 'reserved' WHERE space_id = $space_id");
    }
}

$filter_transc = isset($_GET['transc_id']) ? (int)$_GET['transc_id'] : 0;
$search        = isset($_GET['search']) ? cleanInput($conn, $_GET['search']) : '';
$filter_method = isset($_GET['method']) ? cleanInput($conn, $_GET['method']) : '';

$where = "WHERE 1=1";
if ($filter_transc)         $where .= " AND p.transc_id = $filter_transc";
if (!empty($search))        $where .= " AND (t.bxn_code LIKE '%$search%' OR u.full_name LIKE '%$search%')";
if (!empty($filter_method)) $where .= " AND p.payment_method = '$filter_method'";

$payments = [];
$result = mysqli_query($conn, "
    SELECT p.*,
           t.bxn_code AS txn_code, t.total_amount, t.amount_paid AS txn_amount_paid,
           t.balance, CASE WHEN t.payment_status = 'pending' THEN 'unpaid' ELSE t.payment_status END AS payment_status,
           u.full_name AS customer_name,
           r.full_name AS received_by_name,
           l.lot_code,
           bs_l.building AS section,
           l.block,
           n.niche_code,
           bs_n.building AS building,
           n.level
    FROM payments p
    LEFT JOIN transactions t ON p.transc_id = t.transc_id
    LEFT JOIN users u        ON t.customer_id = u.user_id
    LEFT JOIN users r        ON p.received_by = r.user_id
    LEFT JOIN lots   l       ON t.burial_type = 'lot'   AND t.space_id = l.space_id
    LEFT JOIN burial_spaces bs_l ON l.space_id = bs_l.space_id
    LEFT JOIN niches n       ON t.burial_type = 'niche' AND t.space_id = n.space_id
    LEFT JOIN burial_spaces bs_n ON n.space_id = bs_n.space_id
    $where
    ORDER BY p.payment_date DESC, p.payment_id DESC
");
while ($row = mysqli_fetch_assoc($result)) $payments[] = $row;

$count_total     = count($payments);
$total_collected = array_sum(array_column($payments, 'amount'));

$transactions_list = [];
$rt = mysqli_query($conn, "
    SELECT t.transc_id, t.bxn_code AS txn_code, t.total_amount, t.amount_paid, t.balance,
           CASE WHEN t.payment_status = 'pending' THEN 'unpaid' ELSE t.payment_status END AS payment_status,
           u.full_name
    FROM transactions t
    LEFT JOIN users u ON t.customer_id = u.user_id
    WHERE t.payment_status != 'paid'
    ORDER BY t.created_at DESC
");
while ($row = mysqli_fetch_assoc($rt)) $transactions_list[] = $row;

$preselect_transc = $filter_transc;

$linked_txn = null;
if ($filter_transc) {
    $linked_txn = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT t.*, t.bxn_code AS txn_code,
               CASE WHEN t.payment_status = 'pending' THEN 'unpaid' ELSE t.payment_status END AS payment_status,
               u.full_name AS customer_name
        FROM transactions t
        LEFT JOIN users u ON t.customer_id = u.user_id
        WHERE t.transc_id = $filter_transc
    "));
}

require 'payments-view.php';
?>
