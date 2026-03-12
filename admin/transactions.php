<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['user_id']))     { header("Location: ../auth/login.php");         exit(); }
if ($_SESSION['role'] === 'customer') { header("Location: ../customer/dashboard.php"); exit(); }
$is_staff = ($_SESSION['role'] === 'staff');

$success = "";
$error   = "";
$current_user = (int)$_SESSION['user_id'];

function getSpaceIdForLot($conn, $lot_id) {
    $r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT space_id FROM lots WHERE lot_id = $lot_id"));
    return $r ? (int)$r['space_id'] : 0;
}

function getSpaceIdForNiche($conn, $niche_id) {
    $r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT space_id FROM niches WHERE niche_id = $niche_id"));
    return $r ? (int)$r['space_id'] : 0;
}

if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $txn_code     = cleanInput($conn, $_POST['txn_code']);
    $customer_id  = (int)$_POST['customer_id'];
    $type         = cleanInput($conn, $_POST['type']);
    $total_amount = (float)$_POST['total_amount'];
    $lot_id       = (int)($_POST['lot_id'] ?? 0);
    $niche_id     = (int)($_POST['niche_id'] ?? 0);

    if (!$txn_code || !$customer_id || !$type) {
        $error = "Transaction code, customer, and type are required.";
    } else {
        $burial_type = ($type === 'land') ? 'lot' : 'niche';
        $space_id    = ($burial_type === 'lot') ? getSpaceIdForLot($conn, $lot_id) : getSpaceIdForNiche($conn, $niche_id);

        if (!$space_id) {
            $error = "Please select a valid lot or niche for this transaction.";
        } else {
            $sql = "INSERT INTO transactions (bxn_code, customer_id, burial_type, space_id, total_amount, amount_paid, payment_status, processed_by)
                    VALUES ('$txn_code', $customer_id, '$burial_type', $space_id, '$total_amount', 0, 'pending', $current_user)";
            if (mysqli_query($conn, $sql)) {
                mysqli_query($conn, "UPDATE burial_spaces SET status='reserved' WHERE space_id=$space_id");
                $success = "Transaction added successfully!";
            } else {
                $error = "Could not add transaction: " . mysqli_error($conn);
            }
        }
    }
}

if (isset($_POST['action']) && $_POST['action'] === 'edit') {
    $transc_id    = (int)$_POST['transc_id'];
    $txn_code     = cleanInput($conn, $_POST['txn_code']);
    $customer_id  = (int)$_POST['customer_id'];
    $type         = cleanInput($conn, $_POST['type']);
    $total_amount = (float)$_POST['total_amount'];
    $lot_id       = (int)($_POST['lot_id'] ?? 0);
    $niche_id     = (int)($_POST['niche_id'] ?? 0);

    if (!$txn_code || !$customer_id || !$type) {
        $error = "Transaction code, customer, and type are required.";
    } else {
        $burial_type = ($type === 'land') ? 'lot' : 'niche';
        $space_id    = ($burial_type === 'lot') ? getSpaceIdForLot($conn, $lot_id) : getSpaceIdForNiche($conn, $niche_id);

        if (!$space_id) {
            $error = "Please select a valid lot or niche for this transaction.";
        } else {
            $paid_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT amount_paid FROM transactions WHERE transc_id = $transc_id"));
            $paid = $paid_row ? (float)$paid_row['amount_paid'] : 0;
            if ($paid <= 0)          $new_status = 'pending';
            elseif ($paid >= $total_amount) $new_status = 'paid';
            else                     $new_status = 'partial';

            $sql = "UPDATE transactions SET
                        bxn_code      = '$txn_code',
                        customer_id   = $customer_id,
                        burial_type   = '$burial_type',
                        space_id      = $space_id,
                        total_amount  = '$total_amount',
                        payment_status = '$new_status'
                    WHERE transc_id = $transc_id";
            if (mysqli_query($conn, $sql)) {
                mysqli_query($conn, "UPDATE burial_spaces SET status='reserved' WHERE space_id=$space_id");
                $success = "Transaction updated successfully!";
            } else {
                $error = "Could not update transaction: " . mysqli_error($conn);
            }
        }
    }
}

if (!$is_staff && isset($_GET['delete'])) {
    $transc_id = (int)$_GET['delete'];
    $tr = mysqli_fetch_assoc(mysqli_query($conn, "SELECT space_id FROM transactions WHERE transc_id = $transc_id"));
    $space_id = $tr ? (int)$tr['space_id'] : 0;

    mysqli_query($conn, "DELETE FROM payments WHERE transc_id=$transc_id");
    if (mysqli_query($conn, "DELETE FROM transactions WHERE transc_id=$transc_id")) {
        if ($space_id) {
            $tx_cnt = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM transactions WHERE space_id=$space_id"))[0];
            $dc_cnt = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM deceased WHERE space_id=$space_id"))[0];
            if ($tx_cnt == 0 && $dc_cnt == 0) {
                mysqli_query($conn, "UPDATE burial_spaces SET status='available' WHERE space_id=$space_id");
            }
        }
        $success = "Transaction deleted successfully!";
    } else {
        $error = "Could not delete transaction.";
    }
}

$search = isset($_GET['search']) ? cleanInput($conn, $_GET['search']) : '';
$filter = isset($_GET['status']) ? cleanInput($conn, $_GET['status']) : '';
$ftype  = isset($_GET['type'])   ? cleanInput($conn, $_GET['type'])   : '';

$where = "WHERE 1=1";
if (!empty($search)) $where .= " AND (t.bxn_code LIKE '%$search%' OR u.full_name LIKE '%$search%' OR l.lot_code LIKE '%$search%' OR n.niche_code LIKE '%$search%')";
if (!empty($filter)) {
    $status = ($filter === 'unpaid') ? 'pending' : $filter;
    $where .= " AND t.payment_status = '$status'";
}
if (!empty($ftype)) {
    $btype = ($ftype === 'land') ? 'lot' : 'niche';
    $where .= " AND t.burial_type = '$btype'";
}

$transactions = [];
$result = mysqli_query($conn, "
    SELECT t.transc_id,
           t.bxn_code AS txn_code,
           t.customer_id,
           t.burial_type,
           CASE WHEN t.burial_type='lot' THEN 'land' ELSE 'columbarium' END AS type,
           t.total_amount,
           t.amount_paid,
           t.balance,
           CASE WHEN t.payment_status='pending' THEN 'unpaid' ELSE t.payment_status END AS payment_status,
           t.created_at,
           u.full_name AS customer_name,
           l.lot_id, l.lot_code, l.block, bs_l.building AS section,
           n.niche_id, n.niche_code, n.level, bs_n.building AS building
    FROM transactions t
    LEFT JOIN users u ON t.customer_id = u.user_id
    LEFT JOIN lots l ON t.burial_type='lot' AND t.space_id = l.space_id
    LEFT JOIN burial_spaces bs_l ON l.space_id = bs_l.space_id
    LEFT JOIN niches n ON t.burial_type='niche' AND t.space_id = n.space_id
    LEFT JOIN burial_spaces bs_n ON n.space_id = bs_n.space_id
    $where
    ORDER BY t.created_at DESC
");
while ($row = mysqli_fetch_assoc($result)) $transactions[] = $row;

$stats = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) AS total,
           SUM(CASE WHEN payment_status='paid' THEN 1 ELSE 0 END) AS paid,
           SUM(CASE WHEN payment_status='partial' THEN 1 ELSE 0 END) AS partial,
           SUM(CASE WHEN payment_status='pending' THEN 1 ELSE 0 END) AS unpaid,
           COALESCE(SUM(total_amount),0) AS revenue
    FROM transactions
"));
$count_total   = (int)($stats['total'] ?? 0);
$count_paid    = (int)($stats['paid'] ?? 0);
$count_partial = (int)($stats['partial'] ?? 0);
$count_unpaid  = (int)($stats['unpaid'] ?? 0);
$total_revenue = (float)($stats['revenue'] ?? 0);

$customers_list = [];
$rc = mysqli_query($conn, "SELECT user_id, full_name FROM users WHERE role='customer' ORDER BY full_name ASC");
while ($row = mysqli_fetch_assoc($rc)) $customers_list[] = $row;

$lots_list = [];
$rl = mysqli_query($conn, "
    SELECT l.lot_id, l.lot_code, l.block, l.lot_number, bs.building AS section
    FROM lots l
    JOIN burial_spaces bs ON l.space_id = bs.space_id
    ORDER BY bs.building, l.block, l.lot_number
");
while ($row = mysqli_fetch_assoc($rl)) $lots_list[] = $row;

$niches_list = [];
$rn = mysqli_query($conn, "
    SELECT n.niche_id, n.niche_code, n.level, n.niche_number, bs.building
    FROM niches n
    JOIN burial_spaces bs ON n.space_id = bs.space_id
    ORDER BY bs.building, n.level, n.niche_number
");
while ($row = mysqli_fetch_assoc($rn)) $niches_list[] = $row;

require 'transactions-view.php';
?>
