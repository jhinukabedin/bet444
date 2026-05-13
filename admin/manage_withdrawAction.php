<?php
//Built By Heisenberg: https://t.me/La_familia_es_todo
include 'conn.php';
$config    = require __DIR__ . '/NovaPay_Config.php';
$apiBase   = rtrim($config['api_url'], '/');
$merchantId  = $config['merchantId'];
$merchantKey = $config['merchantKey'];

$DEBUG   = true;
$logFile = 'manage_withdrawAction.debug.log';
function logD($m) { global $DEBUG,$logFile; if($DEBUG) error_log(date('[Y-m-d H:i:s] ').$m."\n",3,$logFile); }

if (!isset($_POST['type'],$_POST['id'])) exit;
$id     = $_POST['id'];
$remark = $_POST['remark'] ?? '';
$today  = date('Y-m-d H:i:s');
logD("Action {$_POST['type']} on withdraw ID $id");

// fetch request
$res = mysqli_query($conn, "SELECT * FROM hintegedukolli WHERE shonu='$id'");
if (!$res || !($row = mysqli_fetch_assoc($res))) exit;
$userId = $row['balakedara'];
$serial = $row['dharavahi'];
$amount = number_format($row['motta'],2,'.','');
logD("User $userId, Serial $serial, Amount $amount");

// get gateway
$gwRes = mysqli_query($conn, "SELECT value FROM tbl_pg WHERE status='1' LIMIT 1");
$gateway = $gwRes ? mysqli_fetch_assoc($gwRes)['value'] : '';
logD("Gateway: $gateway");

// fetch bank details
$stmt = $conn->prepare("
  SELECT phalanubhavi, khatesankhye, kod, khatehesaru, duravani
    FROM khate
   WHERE khatehesaru!='TRC' AND byabaharkarta=?
");
$stmt->bind_param('i',$userId);
$stmt->execute();
$stmt->bind_result($acctName,$acctNo,$ifsc,$bankName,$accountPhone);
$stmt->fetch(); $stmt->close();
logD("Acct: $acctName / $acctNo / IFSC $ifsc / Bank $bankName / Phone $accountPhone");

if ($_POST['type']==='accept' && $gateway==='NovaPay') {
    // build NovaPay withdraw payload
    $orderId     = 'PAYOUT'.$serial;
    $callbackUrl = 'https://bet444.top/admin/NovaPay_Notify.php';
    $pd = [
      'merchantId'   => $merchantId,
      'merchantKey'  => $merchantKey,
      'orderId'      => $orderId,
      'amount'       => $amount,
      'callbackUrl'  => $callbackUrl,
      'account'      => $acctNo,
      'ifsc'         => $ifsc,
      'accountPhone' => $accountPhone,        // fill if you have it
      'personName'   => $acctName,
    ];
    // sign
    // PHP 8+:
    // $tmp = array_filter($pd, fn($v) => $v !== null && $v !== '');
    // PHP 7+:
    $tmp = array_filter($pd, function($v) {
        return $v !== null && $v !== '';
    });
    unset($tmp['sign']);
    ksort($tmp);
    $qs = http_build_query($tmp).'&secret='.$merchantKey;
    $pd['sign'] = strtoupper(md5($qs));
    $json = json_encode($pd, JSON_UNESCAPED_UNICODE);
    logD("Withdraw payload: $json");

    // send
    $ch = curl_init("$apiBase/api/withdraw");
    curl_setopt_array($ch,[
      CURLOPT_POST           => true,
      CURLOPT_POSTFIELDS     => $json,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_HTTPHEADER     => ['Content-Type: application/json']
    ]);
    $resp = curl_exec($ch);
    if(curl_errno($ch)) { logD("Curl error: ".curl_error($ch)); echo 0; exit; }
    curl_close($ch);
    logD("NovaPay withdraw resp: $resp");
    $r = json_decode($resp,true);

    if(isset($r['body']['code']) && $r['body']['code']==1000) {
      // mark as pending
      mysqli_query($conn, "
        UPDATE hintegedukolli
           SET sthiti='2', tike='Processing', dinankavannuracisi='$today'
         WHERE shonu='$id'
      ");
      echo 1;
    } else {
      logD("Error response: ".print_r($r,true));
      echo 0;
    }
}
elseif ($_POST['type']==='reject') {
    mysqli_query($conn, "
      UPDATE hintegedukolli
         SET sthiti='3', tike='Rejected', dinankavannuracisi='$today', remarks='".mysqli_real_escape_string($conn,$remark)."'
       WHERE shonu='$id'
    ");
    mysqli_query($conn, "
      UPDATE shonu_kaichila
         SET motta = ROUND(motta + $amount,2)
       WHERE balakedara = '$userId'
    ");
    logD("Rejected $id, refunded $amount to $userId");
    echo 2;
}