<?php
session_start();
require_once 'db.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_POST['action'] ?? '') !== 'inquire_public') {
    echo json_encode(['status'=>'error','message'=>'Invalid request.']);
    exit();
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status'=>'error','message'=>'Please sign in to submit an inquiry.']);
    exit();
}

$customer_id = (int)$_SESSION['user_id'];
$prop_type   = cleanInput($conn, $_POST['prop_type'] ?? '');
$prop_id     = (int)($_POST['prop_id'] ?? 0);
$full_name   = cleanInput($conn, $_POST['full_name'] ?? '');
$phone       = cleanInput($conn, $_POST['phone'] ?? '');
$preferred   = cleanInput($conn, $_POST['preferred_contact'] ?? 'phone');
$message     = cleanInput($conn, $_POST['message'] ?? '');

if (!in_array($prop_type, ['lot','niche']) || !$prop_id || !$full_name || !$phone) {
    echo json_encode(['status'=>'error','message'=>'Please fill in all required fields.']);
    exit();
}

if ($prop_type === 'lot') {
    $check = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT lot_id, lot_code FROM lots WHERE lot_id=$prop_id AND status='available'"
    ));
} else {
    $check = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT niche_id AS lot_id, niche_code AS lot_code FROM niches WHERE niche_id=$prop_id AND status='available'"
    ));
}

if (!$check) {
    echo json_encode(['status'=>'error','message'=>'This property is no longer available.']);
    exit();
}

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS property_inquiries (
    inquiry_id      INT AUTO_INCREMENT PRIMARY KEY,
    customer_id     INT NOT NULL,
    prop_type       ENUM('lot','niche') NOT NULL,
    prop_id         INT NOT NULL,
    full_name       VARCHAR(150) NOT NULL,
    phone           VARCHAR(30) NOT NULL,
    preferred_contact VARCHAR(50) DEFAULT 'phone',
    message         TEXT,
    status          ENUM('pending','reviewed','contacted','closed') DEFAULT 'pending',
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES users(user_id) ON DELETE CASCADE
)");

$stmt = mysqli_prepare($conn,
    "INSERT INTO property_inquiries (customer_id, prop_type, prop_id, full_name, phone, preferred_contact, message)
     VALUES (?, ?, ?, ?, ?, ?, ?)"
);
mysqli_stmt_bind_param($stmt, 'isisss s', $customer_id, $prop_type, $prop_id, $full_name, $phone, $preferred, $message);

mysqli_stmt_close($stmt);
$stmt = mysqli_prepare($conn,
    "INSERT INTO property_inquiries (customer_id, prop_type, prop_id, full_name, phone, preferred_contact, message)
     VALUES (?, ?, ?, ?, ?, ?, ?)"
);
mysqli_stmt_bind_param($stmt, 'isisss', $customer_id, $prop_type, $prop_id, $full_name, $phone, $preferred);

$ml = addslashes($message);
$pl = addslashes($phone);
$fl = addslashes($full_name);
$pfl = addslashes($preferred);
$res = mysqli_query($conn,
    "INSERT INTO property_inquiries (customer_id, prop_type, prop_id, full_name, phone, preferred_contact, message)
     VALUES ($customer_id, '$prop_type', $prop_id, '$fl', '$pl', '$pfl', '$ml')"
);

if ($res) {
    echo json_encode(['status'=>'success','code'=>$check['lot_code']]);
} else {
    echo json_encode(['status'=>'error','message'=>'Could not save inquiry. Please try again.']);
}