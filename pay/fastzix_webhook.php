<?php
include("../serive/samparka.php");

// Telegram credentials
$bot_token = "7966108798:AAEvijQmVOTz4adCkFS-8ZZx41mcTXHlGYA";
$admin_chat_id = "7637786590";

// Log incoming raw data
file_put_contents("webhook_log.txt", json_encode($_POST) . PHP_EOL, FILE_APPEND);

// Get data from POST
$status = $_POST['status'] ?? '';
$order_id = $_POST['order_id'] ?? '';
$amount = $_POST['amount'] ?? '';
$uid = $_POST['udf1'] ?? '';
$failure_msg = $_POST['message'] ?? 'No message';
$time = $_POST['time'] ?? time();

// Prepare common values
$formatted_time = date("d M Y, h:i A");
$secret_key = "FZ_SECURE_KEY_2024"; // Must match thankyou.php
$msg = ""; // Final Telegram message

// ✅ If payment success, call thankyou.php securely
if ($status === 'SUCCESS' && $order_id) {
    $token = hash('sha256', $order_id . $secret_key);

    $ch = curl_init("https://bet444.top/pay/thankyou.php");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, [
        'order_id' => $order_id,
        'token' => $token
    ]);
    $thankyou_response = curl_exec($ch);
    curl_close($ch);

    // Log thankyou.php result
    file_put_contents("thankyou_response_log.txt", $thankyou_response . PHP_EOL, FILE_APPEND);

    // Prepare Telegram success message
    $msg = "💸 *Recharge Successful*\n"
         . "👤 *UID:* `$uid`\n"
         . "🧾 *Order ID:* `$order_id`\n"
         . "💰 *Amount:* ₹$amount\n"
         . "🕒 *Time:* $formatted_time";
} else {
    // ❌ Failed case — log it and send failure message
    file_put_contents("webhook_failed.txt", json_encode($_POST) . PHP_EOL, FILE_APPEND);

    $msg = "❌ *Recharge Failed*\n"
         . "👤 *UID:* `$uid`\n"
         . "🧾 *Order ID:* `$order_id`\n"
         . "💰 *Amount:* ₹$amount\n"
         . "📩 *Reason:* $failure_msg\n"
         . "🕒 *Time:* $formatted_time";
}

// 📤 Send Telegram message if $msg is ready
if (!empty($msg)) {
    $tg_url = "https://api.telegram.org/bot$bot_token/sendMessage";
    $payload = [
        'chat_id' => $admin_chat_id,
        'text' => $msg,
        'parse_mode' => 'Markdown'
    ];

    $tg = curl_init($tg_url);
    curl_setopt($tg, CURLOPT_POST, true);
    curl_setopt($tg, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($tg, CURLOPT_RETURNTRANSFER, true);
    $tg_response = curl_exec($tg);
    curl_close($tg);

    // Optional: log Telegram response
    file_put_contents("telegram_error_log.txt", $tg_response . PHP_EOL, FILE_APPEND);
}

// ✅ Always respond 200 to FastZix
http_response_code(200);
exit;
?>
