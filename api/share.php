<?php
require __DIR__ . '/common.php';

$body = json_decode(file_get_contents('php://input'), true);
if (!is_array($body)) {
  $body = $_POST;
}

$id = strtoupper(preg_replace('/\s+/', '', (string)($body['shipment'] ?? '')));
if (!preg_match('/^TNU\d{4,8}$/', $id)) {
  out(['error' => 'Invalid shipment number'], 400);
}
if (!isset(read_json('shipments.json')[$id])) {
  out(['error' => 'Shipment not found'], 404);
}

$shares = purge_expired(read_json('shares.json'));

// Only one active share per shipment. A new share replaces the old one.
foreach ($shares as $code => $share) {
  if ($share['shipment'] === $id) {
    unset($shares[$code]);
  }
}

// Public code for the customer: 6 characters, never a code already in use.
$alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
do {
  $code = '';
  for ($i = 0; $i < 6; $i++) {
    $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
  }
} while (isset($shares[$code]));

// Private key for the driver's phone. Only its hash is stored.
$secret = rtrim(strtr(base64_encode(random_bytes(18)), '+/', '-_'), '=');

$expires = time() + 12 * 3600;
$shares[$code] = [
  'shipment' => $id,
  'secret_hash' => hash('sha256', $secret),
  'expires' => $expires,
];
write_json('shares.json', $shares);

out(['code' => $code, 'secret' => $secret, 'expires' => $expires]);
