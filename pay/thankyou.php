<?php
ob_start();
ini_set('display_errors', 0);
error_reporting(0);
date_default_timezone_set("Asia/Kolkata");

include("../serive/samparka.php");

// Accept only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Method Not Allowed
    exit;
}

$order_id = $_POST['order_id'] ?? '';
$token = $_POST['token'] ?? '';

$secret = "FZ_SECURE_KEY_2024"; // Change this key
$valid_token = hash('sha256', $order_id . $secret);

if (!$order_id || $token !== $valid_token) {
    http_response_code(403); // Forbidden
    exit;
}

// Check if already processed
$res = mysqli_query($conn, "SELECT * FROM thevani WHERE dharavahi = '$order_id' AND sthiti = 0");
if (!$res || mysqli_num_rows($res) === 0) exit;

$row = mysqli_fetch_assoc($res);
$uid = $row['balakedara'];
$amount = floatval($row['motta']);

// Update wallet
$wallet = mysqli_query($conn, "SELECT motta FROM shonu_kaichila WHERE balakedara = '$uid'");
if (!$wallet || mysqli_num_rows($wallet) === 0) exit;

$bal = mysqli_fetch_assoc($wallet);
$new_bal = floatval($bal['motta']) + $amount;

mysqli_query($conn, "UPDATE shonu_kaichila SET motta = '$new_bal' WHERE balakedara = '$uid'");
mysqli_query($conn, "UPDATE thevani SET sthiti = 1, dinankavannuracisi = NOW() WHERE dharavahi = '$order_id'");

// ✅ Log it
$log_data = [
    'order_id' => $order_id,
    'uid' => $uid,
    'amount' => $amount,
    'time' => date("Y-m-d H:i:s"),
    'ip' => $_SERVER['REMOTE_ADDR']
];
file_put_contents("recharge_success_log.txt", json_encode($log_data) . PHP_EOL, FILE_APPEND);

exit;
?>