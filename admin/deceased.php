<?php
session_start();
require_once '../db.php';

if (!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit(); }
if ($_SESSION['role'] === 'customer') { header("Location: ../customer/dashboard.php"); exit(); }
$is_staff = ($_SESSION['role'] === 'staff');

$success = "";
$error   = "";

define('LOT_MAX', 2);
define('NICHE_MAX', 5);

if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $first_name        = cleanInput($conn, $_POST['first_name']);
    $last_name         = cleanInput($conn, $_POST['last_name']);
    $middle_name       = cleanInput($conn, $_POST['middle_name']);
    $date_of_birth     = cleanInput($conn, $_POST['date_of_birth']);
    $date_of_death     = cleanInput($conn, $_POST['date_of_death']);
    $date_of_interment = cleanInput($conn, $_POST['date_of_interment']);
    $burial_type_ui    = cleanInput($conn, $_POST['burial_type']);
    $customer_id       = (int)($_POST['customer_id'] ?? 0);
    $lot_id            = (int)($_POST['lot_id'] ?? 0);
    $niche_id          = (int)($_POST['niche_id'] ?? 0);
    $notes             = cleanInput($conn, $_POST['notes']);

    if (!$first_name || !$last_name || !$date_of_death || !$date_of_interment || !$burial_type_ui) {
        $error = "Please fill in all required fields.";
    } elseif (!$customer_id) {
        $error = "Customer is required.";
    } else {
        $burial_type = ($burial_type_ui === 'land') ? 'lot' : 'niche';
        $space_id = 0;
        if ($burial_type === 'lot' && $lot_id) {
            $r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT space_id FROM lots WHERE lot_id = $lot_id"));
            $space_id = $r ? (int)$r['space_id'] : 0;
        }
        if ($burial_type === 'niche' && $niche_id) {
            $r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT space_id FROM niches WHERE niche_id = $niche_id"));
            $space_id = $r ? (int)$r['space_id'] : 0;
        }

        if (!$space_id) {
            $error = "Please select a valid lot or niche.";
        } else {
            $sql = "INSERT INTO deceased
                    (first_name, last_name, middle_name, date_of_birth, date_of_death, date_of_interment, burial_type, space_id, customer_id, notes)
                    VALUES
                    ('$first_name', '$last_name', '$middle_name', " . ($date_of_birth ? "'$date_of_birth'" : "NULL") . ", '$date_of_death', '$date_of_interment', '$burial_type', $space_id, $customer_id, '$notes')";
            if (mysqli_query($conn, $sql)) {
                mysqli_query($conn, "UPDATE burial_spaces SET status='occupied' WHERE space_id=$space_id");
                $success = "Deceased record added successfully!";
            } else {
                $error = "Could not add record: " . mysqli_error($conn);
            }
        }
    }
}

if (isset($_POST['action']) && $_POST['action'] === 'edit') {
    $deceased_id       = (int)$_POST['deceased_id'];
    $first_name        = cleanInput($conn, $_POST['first_name']);
    $last_name         = cleanInput($conn, $_POST['last_name']);
    $middle_name       = cleanInput($conn, $_POST['middle_name']);
    $date_of_birth     = cleanInput($conn, $_POST['date_of_birth']);
    $date_of_death     = cleanInput($conn, $_POST['date_of_death']);
    $date_of_interment = cleanInput($conn, $_POST['date_of_interment']);
    $burial_type_ui    = cleanInput($conn, $_POST['burial_type']);
    $customer_id       = (int)($_POST['customer_id'] ?? 0);
    $lot_id            = (int)($_POST['lot_id'] ?? 0);
    $niche_id          = (int)($_POST['niche_id'] ?? 0);
    $notes             = cleanInput($conn, $_POST['notes']);

    if (!$first_name || !$last_name || !$date_of_death || !$date_of_interment || !$burial_type_ui) {
        $error = "Please fill in all required fields.";
    } elseif (!$customer_id) {
        $error = "Customer is required.";
    } else {
        $burial_type = ($burial_type_ui === 'land') ? 'lot' : 'niche';
        $space_id = 0;
        if ($burial_type === 'lot' && $lot_id) {
            $r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT space_id FROM lots WHERE lot_id = $lot_id"));
            $space_id = $r ? (int)$r['space_id'] : 0;
        }
        if ($burial_type === 'niche' && $niche_id) {
            $r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT space_id FROM niches WHERE niche_id = $niche_id"));
            $space_id = $r ? (int)$r['space_id'] : 0;
        }

        if (!$space_id) {
            $error = "Please select a valid lot or niche.";
        } else {
            $sql = "UPDATE deceased SET
                        first_name        = '$first_name',
                        last_name         = '$last_name',
                        middle_name       = '$middle_name',
                        date_of_birth     = " . ($date_of_birth ? "'$date_of_birth'" : "NULL") . ",
                        date_of_death     = '$date_of_death',
                        date_of_interment = '$date_of_interment',
                        burial_type       = '$burial_type',
                        space_id          = $space_id,
                        customer_id       = $customer_id,
                        notes             = '$notes'
                    WHERE deceased_id = $deceased_id";
            if (mysqli_query($conn, $sql)) {
                mysqli_query($conn, "UPDATE burial_spaces SET status='occupied' WHERE space_id=$space_id");
                $success = "Deceased record updated successfully!";
            } else {
                $error = "Could not update record: " . mysqli_error($conn);
            }
        }
    }
}

if (!$is_staff && isset($_GET['delete'])) {
    $deceased_id = (int)$_GET['delete'];
    if (mysqli_query($conn, "DELETE FROM deceased WHERE deceased_id = $deceased_id")) {
        $success = "Deceased record deleted successfully!";
    } else {
        $error = "Could not delete record.";
    }
}

$search = isset($_GET['search']) ? cleanInput($conn, $_GET['search']) : '';
$where = "WHERE 1=1";
if (!empty($search)) {
    $where .= " AND (d.first_name LIKE '%$search%' OR d.last_name LIKE '%$search%' OR d.middle_name LIKE '%$search%')";
}

$deceased = [];
$result = mysqli_query($conn, "
    SELECT d.deceased_id,
           d.first_name, d.last_name, d.middle_name,
           d.date_of_birth, d.date_of_death, d.date_of_interment,
           CASE WHEN d.burial_type='lot' THEN 'land' ELSE 'columbarium' END AS burial_type,
           d.space_id, d.customer_id, d.notes,
           u.full_name AS customer_name,
           l.lot_id, l.lot_code, l.block, bs_l.building AS section,
           n.niche_id, n.niche_code, n.level, bs_n.building AS building
    FROM deceased d
    LEFT JOIN users u ON d.customer_id = u.user_id
    LEFT JOIN lots l ON d.burial_type='lot' AND d.space_id = l.space_id
    LEFT JOIN burial_spaces bs_l ON l.space_id = bs_l.space_id
    LEFT JOIN niches n ON d.burial_type='niche' AND d.space_id = n.space_id
    LEFT JOIN burial_spaces bs_n ON n.space_id = bs_n.space_id
    $where
    ORDER BY d.date_of_interment DESC
");
while ($row = mysqli_fetch_assoc($result)) $deceased[] = $row;

$count_total = count($deceased);

$customers_list = [];
$r3 = mysqli_query($conn, "SELECT user_id, full_name FROM users WHERE role='customer' ORDER BY full_name ASC");
while ($row = mysqli_fetch_assoc($r3)) $customers_list[] = $row;

$js_lots = [];
$r_lots = mysqli_query($conn, "
    SELECT l.lot_id, l.lot_code, l.block, bs.building AS section,
           (SELECT COUNT(*) FROM deceased d WHERE d.burial_type='lot' AND d.space_id = l.space_id) AS used
    FROM lots l
    JOIN burial_spaces bs ON l.space_id = bs.space_id
    ORDER BY bs.building, l.block, l.lot_number
");
while ($row = mysqli_fetch_assoc($r_lots)) $js_lots[] = $row;

$js_niches = [];
$r_niches = mysqli_query($conn, "
    SELECT n.niche_id, n.niche_code, n.level, bs.building,
           (SELECT COUNT(*) FROM deceased d WHERE d.burial_type='niche' AND d.space_id = n.space_id) AS used
    FROM niches n
    JOIN burial_spaces bs ON n.space_id = bs.space_id
    ORDER BY bs.building, n.level, n.niche_number
");
while ($row = mysqli_fetch_assoc($r_niches)) $js_niches[] = $row;

$js_cust_lots = [];
$rc_lots = mysqli_query($conn, "
    SELECT DISTINCT t.customer_id, l.lot_id
    FROM transactions t
    JOIN lots l ON t.burial_type='lot' AND t.space_id = l.space_id
    WHERE t.customer_id IS NOT NULL
");
while ($row = mysqli_fetch_assoc($rc_lots)) {
    $cid = (string)$row['customer_id'];
    if (!isset($js_cust_lots[$cid])) $js_cust_lots[$cid] = [];
    $js_cust_lots[$cid][] = (int)$row['lot_id'];
}

$js_cust_niches = [];
$rc_niches = mysqli_query($conn, "
    SELECT DISTINCT t.customer_id, n.niche_id
    FROM transactions t
    JOIN niches n ON t.burial_type='niche' AND t.space_id = n.space_id
    WHERE t.customer_id IS NOT NULL
");
while ($row = mysqli_fetch_assoc($rc_niches)) {
    $cid = (string)$row['customer_id'];
    if (!isset($js_cust_niches[$cid])) $js_cust_niches[$cid] = [];
    $js_cust_niches[$cid][] = (int)$row['niche_id'];
}

require 'deceased-view.php';
?>

