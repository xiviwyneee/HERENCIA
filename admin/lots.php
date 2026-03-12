<?php

session_start();
require_once '../db.php';

if (!isset($_SESSION['user_id'])) { header("Location: ../auth/login.php"); exit(); }
if ($_SESSION['role'] === 'customer') { header("Location: ../customer/dashboard.php"); exit(); }
$is_staff = ($_SESSION['role'] === 'staff');

$success = "";
$error   = "";

if ($is_staff && isset($_POST['action'])) {
    $error = "Staff accounts cannot modify lots.";
}
if ($is_staff && isset($_GET['delete'])) {
    $error = "Staff accounts cannot delete lots.";
}

if (!$is_staff && isset($_POST['action']) && $_POST['action'] === 'add') {
    $lot_code   = cleanInput($conn, $_POST['lot_code']);
    $section    = cleanInput($conn, $_POST['section']);
    $block      = cleanInput($conn, $_POST['block']);
    $lot_number = cleanInput($conn, $_POST['lot_number']);
    $price      = cleanInput($conn, $_POST['price']);
    $status     = cleanInput($conn, $_POST['status']);
    $notes      = cleanInput($conn, $_POST['notes']);

    if (empty($lot_code) || empty($section) || empty($block) || empty($lot_number) || $price === '') {
        $error = "Please fill in all required fields.";
    } else {
        $count_in_block = mysqli_fetch_row(mysqli_query($conn,
            "SELECT COUNT(*) FROM lots l JOIN burial_spaces bs ON l.space_id = bs.space_id WHERE bs.building='$section' AND l.block='$block'"))[0];
        if ($count_in_block >= 6) {
            $error = "Block $block in Section $section already has 6 lots. The limit per block is 6.";
        } else {
            $sql_space = "INSERT INTO burial_spaces (space_type, space_code, building, price, status, notes)
                          VALUES ('lot', '$lot_code', '$section', '$price', '$status', '$notes')";
            if (mysqli_query($conn, $sql_space)) {
                $space_id = (int)mysqli_insert_id($conn);
                $sql_lot  = "INSERT INTO lots (space_id, lot_code, block, lot_number)
                            VALUES ($space_id, '$lot_code', '$block', '$lot_number')";
                if (mysqli_query($conn, $sql_lot)) {
                    $success = "Lot added successfully!";
                } else {
                    mysqli_query($conn, "DELETE FROM burial_spaces WHERE space_id = $space_id");
                    $error = "Lot code already exists. Please use a unique code.";
                }
            } else {
                $error = "Lot code already exists. Please use a unique code.";
            }
        }
    }
}

if (!$is_staff && isset($_POST['action']) && $_POST['action'] === 'edit') {
    $lot_id     = cleanInput($conn, $_POST['lot_id']);
    $lot_code   = cleanInput($conn, $_POST['lot_code']);
    $section    = cleanInput($conn, $_POST['section']);
    $block      = cleanInput($conn, $_POST['block']);
    $lot_number = cleanInput($conn, $_POST['lot_number']);
    $price      = cleanInput($conn, $_POST['price']);
    $status     = cleanInput($conn, $_POST['status']);
    $notes      = cleanInput($conn, $_POST['notes']);

    $space = mysqli_fetch_assoc(mysqli_query($conn, "SELECT space_id FROM lots WHERE lot_id='$lot_id'"));
    $space_id = $space ? (int)$space['space_id'] : 0;

    if (!$space_id) {
        $error = "Could not find the linked burial space for this lot.";
    } else {
        $sql_space = "UPDATE burial_spaces SET
                        space_code = '$lot_code',
                        building   = '$section',
                        price      = '$price',
                        status     = '$status',
                        notes      = '$notes'
                      WHERE space_id = $space_id";
        $sql_lot = "UPDATE lots SET
                        lot_code   = '$lot_code',
                        block      = '$block',
                        lot_number = '$lot_number'
                    WHERE lot_id = '$lot_id'";

        if (mysqli_query($conn, $sql_space) && mysqli_query($conn, $sql_lot)) {
            $success = "Lot updated successfully!";
        } else {
            $error = "Could not update lot. Lot code may already exist.";
        }
    }
}

if (!$is_staff && isset($_GET['delete'])) {
    $lot_id = cleanInput($conn, $_GET['delete']);
    $space = mysqli_fetch_assoc(mysqli_query($conn, "SELECT space_id FROM lots WHERE lot_id='$lot_id'"));
    $space_id = $space ? (int)$space['space_id'] : 0;

    if (!$space_id) {
        $error = "Could not find the linked burial space for this lot.";
    } else {
        $tx_cnt = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM transactions WHERE space_id=$space_id"))[0];
        $dc_cnt = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM deceased WHERE space_id=$space_id"))[0];

        if ($tx_cnt > 0 || $dc_cnt > 0) {
            $error = "Could not delete lot. It is linked to a transaction or deceased record.";
        } else {
            if (mysqli_query($conn, "DELETE FROM lots WHERE lot_id='$lot_id'")) {
                mysqli_query($conn, "DELETE FROM burial_spaces WHERE space_id=$space_id");
                $success = "Lot deleted successfully!";
            } else {
                $error = "Could not delete lot.";
            }
        }
    }
}

$search = isset($_GET['search']) ? cleanInput($conn, $_GET['search']) : '';
$filter = isset($_GET['status']) ? cleanInput($conn, $_GET['status']) : '';

$where = "WHERE bs.space_type='lot'";
if (!empty($search)) $where .= " AND (l.lot_code LIKE '%$search%' OR bs.building LIKE '%$search%' OR l.block LIKE '%$search%' OR l.lot_number LIKE '%$search%')";
if (!empty($filter)) $where .= " AND bs.status = '$filter'";

$lots = [];
$result = mysqli_query($conn, "
    SELECT l.lot_id, l.lot_code, l.block, l.lot_number,
           bs.building AS section, bs.price, bs.status, bs.notes
    FROM lots l
    JOIN burial_spaces bs ON l.space_id = bs.space_id
    $where
    ORDER BY bs.building, l.block, l.lot_number ASC
");
while ($row = mysqli_fetch_assoc($result)) $lots[] = $row;

$count_available = $count_occupied = $count_reserved = 0;
$result2 = mysqli_query($conn, "SELECT status, COUNT(*) as total FROM burial_spaces WHERE space_type='lot' GROUP BY status");
while ($row = mysqli_fetch_assoc($result2)) {
    if ($row['status'] === 'available') $count_available = $row['total'];
    if ($row['status'] === 'occupied')  $count_occupied  = $row['total'];
    if ($row['status'] === 'reserved')  $count_reserved  = $row['total'];
}
$count_total = $count_available + $count_occupied + $count_reserved;

require 'lots-view.php';
?>
