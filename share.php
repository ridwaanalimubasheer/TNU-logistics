<?php
require __DIR__ . '/common.php';

$body = json_decode(file_get_contents('php://input'), true);
if (!is_array($body)) {
  $body = $_POST;
}

$owner = driver_id((string)($body['token'] ?? ''));
if ($owner === null) {
  out(['error' => 'Not authorised'], 401);
}

$id = strtoupper(preg_replace('/\s+/', '', (string)($body['shipment'] ?? '')));
if (!preg_match('/^TNU\d{4,8}$/', $id)) {
  out(['error' => 'Invalid shipment number'], 400);
}
if (!isset(read_json('shipments.json')[$id])) {
  out(['error' => 'Shipment not found'], 404);
}

$shares = purge_expired(read_json('shares.json'));

// Replace any earlier code this driver issued for this shipment.
foreach ($shares as $code => $share) {
  if ($share['shipment'] === $id && $share['owner'] === $owner) {
    unset($shares[$code]);
  }
}

// Random 6-character code without easily confused characters, and never a code already in use.
$alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
do {
  $code = '';
  for ($i = 0; $i < 6; $i++) {
    $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
  }
} while (isset($shares[$code]));

$expires = time() + 12 * 3600;
$shares[$code] = ['shipment' => $id, 'owner' => $owner, 'expires' => $expires];
write_json('shares.json', $shares);

out(['code' => $code, 'expires' => $expires]);
