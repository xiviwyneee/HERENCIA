<?php

session_start();
require_once '../db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
if ($_SESSION['role'] === 'customer') {
    header("Location: ../customer/dashboard.php");
    exit();
}
$is_staff = ($_SESSION['role'] === 'staff');

$success = "";
$error   = "";

if ($is_staff && isset($_POST['action'])) {
    $error = "Staff accounts cannot modify niches.";
}
if ($is_staff && isset($_GET['delete'])) {
    $error = "Staff accounts cannot delete niches.";
}

if (!$is_staff && isset($_POST['action']) && $_POST['action'] === 'add') {
    $niche_code   = cleanInput($conn, $_POST['niche_code']);
    $building     = cleanInput($conn, $_POST['building']);
    $level        = cleanInput($conn, $_POST['level']);
    $niche_number = cleanInput($conn, $_POST['niche_number']);
    $price        = cleanInput($conn, $_POST['price']);
    $status       = cleanInput($conn, $_POST['status']);
    $notes        = cleanInput($conn, $_POST['notes']);

    if (empty($niche_code) || empty($building) || empty($level) || empty($niche_number) || $price === '') {
        $error = "Please fill in all required fields.";
    } else {
        $sql_space = "INSERT INTO burial_spaces (space_type, space_code, building, price, status, notes)
                      VALUES ('niche', '$niche_code', '$building', '$price', '$status', '$notes')";
        if (mysqli_query($conn, $sql_space)) {
            $space_id = (int)mysqli_insert_id($conn);
            $sql_niche = "INSERT INTO niches (space_id, niche_code, level, niche_number)
                          VALUES ($space_id, '$niche_code', '$level', '$niche_number')";
            if (mysqli_query($conn, $sql_niche)) {
                $success = "Niche added successfully!";
            } else {
                mysqli_query($conn, "DELETE FROM burial_spaces WHERE space_id = $space_id");
                $error = "Niche code already exists. Please use a unique code.";
            }
        } else {
            $error = "Niche code already exists. Please use a unique code.";
        }
    }
}

if (!$is_staff && isset($_POST['action']) && $_POST['action'] === 'edit') {
    $niche_id     = cleanInput($conn, $_POST['niche_id']);
    $niche_code   = cleanInput($conn, $_POST['niche_code']);
    $building     = cleanInput($conn, $_POST['building']);
    $level        = cleanInput($conn, $_POST['level']);
    $niche_number = cleanInput($conn, $_POST['niche_number']);
    $price        = cleanInput($conn, $_POST['price']);
    $status       = cleanInput($conn, $_POST['status']);
    $notes        = cleanInput($conn, $_POST['notes']);

    $space = mysqli_fetch_assoc(mysqli_query($conn, "SELECT space_id FROM niches WHERE niche_id='$niche_id'"));
    $space_id = $space ? (int)$space['space_id'] : 0;

    if (!$space_id) {
        $error = "Could not find the linked burial space for this niche.";
    } else {
        $sql_space = "UPDATE burial_spaces SET
                        space_code = '$niche_code',
                        building   = '$building',
                        price      = '$price',
                        status     = '$status',
                        notes      = '$notes'
                      WHERE space_id = $space_id";
        $sql_niche = "UPDATE niches SET
                        niche_code   = '$niche_code',
                        level        = '$level',
                        niche_number = '$niche_number'
                      WHERE niche_id = '$niche_id'";

        if (mysqli_query($conn, $sql_space) && mysqli_query($conn, $sql_niche)) {
            $success = "Niche updated successfully!";
        } else {
            $error = "Could not update niche. Code may already exist.";
        }
    }
}

if (!$is_staff && isset($_GET['delete'])) {
    $niche_id = cleanInput($conn, $_GET['delete']);
    $space = mysqli_fetch_assoc(mysqli_query($conn, "SELECT space_id FROM niches WHERE niche_id='$niche_id'"));
    $space_id = $space ? (int)$space['space_id'] : 0;

    if (!$space_id) {
        $error = "Could not find the linked burial space for this niche.";
    } else {
        $tx_cnt = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM transactions WHERE space_id=$space_id"))[0];
        $dc_cnt = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM deceased WHERE space_id=$space_id"))[0];

        if ($tx_cnt > 0 || $dc_cnt > 0) {
            $error = "Could not delete niche. It is linked to a transaction or deceased record.";
        } else {
            if (mysqli_query($conn, "DELETE FROM niches WHERE niche_id = '$niche_id'")) {
                mysqli_query($conn, "DELETE FROM burial_spaces WHERE space_id=$space_id");
                $success = "Niche deleted successfully!";
            } else {
                $error = "Could not delete niche.";
            }
        }
    }
}

$search = isset($_GET['search']) ? cleanInput($conn, $_GET['search']) : '';
$filter = isset($_GET['status']) ? cleanInput($conn, $_GET['status']) : '';

$where = "WHERE bs.space_type='niche'";
if (!empty($search)) {
    $where .= " AND (n.niche_code LIKE '%$search%' OR bs.building LIKE '%$search%' OR n.level LIKE '%$search%' OR n.niche_number LIKE '%$search%')";
}
if (!empty($filter)) {
    $where .= " AND bs.status = '$filter'";
}

$niches = [];
$result = mysqli_query($conn, "
    SELECT n.niche_id, n.niche_code, n.level, n.niche_number,
           bs.building, bs.price, bs.status, bs.notes
    FROM niches n
    JOIN burial_spaces bs ON n.space_id = bs.space_id
    $where
    ORDER BY bs.building, n.level+0, n.niche_number+0 ASC
");
while ($row = mysqli_fetch_assoc($result)) {
    $niches[] = $row;
}

$count_available = 0;
$count_occupied  = 0;
$count_reserved  = 0;
$result2 = mysqli_query($conn, "SELECT status, COUNT(*) as total FROM burial_spaces WHERE space_type='niche' GROUP BY status");
while ($row = mysqli_fetch_assoc($result2)) {
    if ($row['status'] === 'available') $count_available = $row['total'];
    if ($row['status'] === 'occupied')  $count_occupied  = $row['total'];
    if ($row['status'] === 'reserved')  $count_reserved  = $row['total'];
}
$count_total = $count_available + $count_occupied + $count_reserved;

require 'niches-view.php';
?>
