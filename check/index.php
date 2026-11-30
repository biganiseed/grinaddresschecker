<?php
require_once __DIR__ . "/bech32.php";
require_once __DIR__ . "/base32.php";

use Base32\Base32;

const TOR_PROXY = "127.0.0.1:9050";

$requestPath = explode('?', $_SERVER['REQUEST_URI'] ?? '', 2)[0];
$isWalletCheckApi = str_starts_with($requestPath, '/walletcheck/');
if ($isWalletCheckApi && $_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    http_response_code(405);
    exit;
}

function finishWalletCheck(bool $reachable, int $status, string $error = ''): never
{
    global $isWalletCheckApi;
    if ($isWalletCheckApi) {
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        header('Cache-Control: no-store');
        exit(json_encode(['isWalletValid' => $reachable]));
    }

    http_response_code($status);
    if ($status === 400) {
        exit($error);
    }
    header('Content-Type: application/json');
    exit(json_encode(['error' => $error]));
}

$wallet = $isWalletCheckApi
    ? rawurldecode(substr($requestPath, strlen('/walletcheck/')))
    : ($_POST['wallet'] ?? null);

if (!is_string($wallet)) {
    finishWalletCheck(false, 400, 'missing arguments');
}

$wallet = trim($wallet);
if (!preg_match('/^grin1[qpzry9x8gf2tvdw0s3jn54khce6mua7l]{58}$/D', $wallet)) {
    finishWalletCheck(false, 400, 'invalid arguments');
}

// let's find the public key...
try {
    $data = decodeRaw($wallet)[1]; // bech32 decode
    $decoded = convertBits($data, count($data), 5, 8, false);
    if (count($decoded) !== 32) {
        throw new Exception('Invalid public key length');
    }
} catch (Throwable $error) {
    finishWalletCheck(false, 400, 'invalid arguments');
}
$pkb = pack("C*", ...$decoded); // binary public key
// let's get the checksum
$checksum = hash("sha3-256", b".onion checksum" . $pkb . "\x03", true);
$u = unpack("C*", $checksum);
$cut = $checksum[0] . $checksum[1]; // cut a bit...
$wallet = strtolower(Base32::encode($pkb . $cut . "\x03")); // money!
if (strlen($wallet) === 56) {
    $wallet = "http://{$wallet}.onion";
}

$address = "{$wallet}/v2/foreign";

$params = json_encode([
    "jsonrpc" => "2.0",
    "id" => uniqid(),
    "method" => "check_version",
]);
$headers = [
    'Cache-Control: no-cache',
    'Pragma: no-cache',
    'Content-Type: application/json',
    'Content-Length: ' . strlen($params),
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_AUTOREFERER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
curl_setopt($ch, CURLOPT_HEADER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_URL, $address);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_PROXY, TOR_PROXY);
curl_setopt($ch, CURLOPT_PROXYTYPE, CURLPROXY_SOCKS5_HOSTNAME);
curl_setopt($ch, CURLOPT_TIMEOUT, 40);
curl_setopt($ch, CURLOPT_FRESH_CONNECT, true);
curl_setopt($ch, CURLOPT_TCP_NODELAY, false);
curl_setopt($ch, CURLOPT_TCP_FASTOPEN, true);

$output = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);
$reachable = $httpcode === 200;
finishWalletCheck($reachable, $reachable ? 200 : 404, $reachable ? '' : 'not reachable');
