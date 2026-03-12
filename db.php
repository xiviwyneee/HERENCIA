<?php
$host = "localhost";   
$user = "root";        
$pass = "";            
$db   = "cemetery_db"; 
$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

define('SITE_NAME', 'Herencia Memorial Park');
define('CURRENCY',  '&#8369;');

function formatPrice($amount) {
    return CURRENCY . number_format($amount, 2);
}

function cleanInput($conn, $data) {
    $data = trim($data);              
    $data = htmlspecialchars($data); 
    $data = mysqli_real_escape_string($conn, $data); 
    return $data;
}

function generateTxnCode() {
    $date   = date('Ymd');                        
    $random = strtoupper(substr(uniqid(), -5));   
    return "TXN-" . $date . "-" . $random;        
}
?>
