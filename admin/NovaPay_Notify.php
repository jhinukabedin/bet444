<?php
// Built By Heisenberg: https://t.me/La_familia_es_todo

// ==== CONFIGURATION ====
$debug = true;                              // <-- Set to false to disable debug logging
$logFile = __DIR__ . '/NovaPay_Notify.debug.log';

// Helper for conditional logging
function logDebug(string $msg): void {
    global $debug, $logFile;
    if (!$debug) return;
    file_put_contents($logFile, date('[Y-m-d H:i:s] ') . $msg . PHP_EOL, FILE_APPEND);
}

// ==== BOOTSTRAP ====
include 'conn.php';
$config = require __DIR__ . '/NovaPay_Config.php';
$key    = $config['merchantKey'] ?? '';
logDebug("Starting callback handler");

// ==== INPUT ====
$raw = file_get_contents('php://input');
logDebug("Raw POST data: $raw");
$data = json_decode($raw, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    logDebug("JSON parse error: " . json_last_error_msg());
    exit('fail(json)');
}

// ==== SIGN CHECK ====
if (empty($data['sign'])) {
    logDebug("Missing sign in payload");
    exit('fail(sign)');
}
$recvSign = $data['sign'];
unset($data['sign']);
logDebug("Received sign: $recvSign");

// verify sign
// PHP 8+:
// $pf = array_filter($data, fn($v) => $v !== null && $v !== '');
// PHP 7+:
$pf = array_filter($data, function($v) {
    return $v !== null && $v !== '';
});
ksort($pf);
$qs = http_build_query($pf) . '&secret=' . $key;
$calcSign = strtoupper(md5($qs));
logDebug("String to sign: $qs");
logDebug("Calculated sign: $calcSign");

if ($calcSign !== $recvSign) {
    logDebug("Signature mismatch");
    exit('fail(sign mismatch)');
}
logDebug("Signature verified");

// ==== BUSINESS LOGIC ====
$serial  = $data['orderId']  ?? '';
$order = substr($serial, strlen('PAYOUT'));
$status = $data['status'];
logDebug("Order ID: $order, Status: $status");

if ($status === "success") {
    $sql = "UPDATE hintegedukolli
               SET sthiti='1', tike='Completed'
             WHERE dharavahi=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 's', $order);
    mysqli_stmt_execute($stmt);
    logDebug("Marked order $order as Completed, affected rows: " . mysqli_stmt_affected_rows($stmt));
    mysqli_stmt_close($stmt);

} elseif ($status === "failed") {
    // mark failed
    $sql = "UPDATE hintegedukolli
               SET sthiti='3', tike='Failed'
             WHERE dharavahi=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 's', $order);
    mysqli_stmt_execute($stmt);
    logDebug("Marked order $order as Failed, affected rows: " . mysqli_stmt_affected_rows($stmt));
    mysqli_stmt_close($stmt);

    // refund
    $sql = "SELECT balakedara, motta FROM hintegedukolli WHERE dharavahi=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 's', $order);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $balakedara, $motta);
    if (mysqli_stmt_fetch($stmt)) {
        logDebug("Refunding {$motta} to agent {$balakedara}");
        mysqli_stmt_close($stmt);

        $sql2 = "UPDATE shonu_kaichila
                    SET motta = ROUND(motta + ?, 2)
                  WHERE balakedara = ?";
        $stmt2 = mysqli_prepare($conn, $sql2);
        mysqli_stmt_bind_param($stmt2, 'ds', $motta, $balakedara);
        mysqli_stmt_execute($stmt2);
        logDebug("Refund update affected rows: " . mysqli_stmt_affected_rows($stmt2));
        mysqli_stmt_close($stmt2);
    } else {
        logDebug("No record found to refund for order $order");
        mysqli_stmt_close($stmt);
    }
} else {
    logDebug("Status $status does not trigger any DB update");
}
// other statuses (1,2,9) = in progress
// ==== FINISH ====
logDebug("Callback handling complete, returning success");
echo 'success';