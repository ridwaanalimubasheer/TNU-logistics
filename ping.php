<?php
require __DIR__ . '/common.php';
$c = cfg();

$body = json_decode(file_get_contents('php://input'), true);
if (!is_array($body)) {
  $body = $_POST;
}

$token = (string)($body['token'] ?? '');
$authorised = false;
foreach ($c['driver_tokens'] as $t) {
  if (hash_equals($t, $token)) {
    $authorised = true;
  }
}
if (!$authorised) {
  out(['error' => 'Not authorised'], 401);
}

$id = strtoupper(preg_replace('/\s+/', '', (string)($body['shipment'] ?? '')));
if (!preg_match('/^TNU\d{4,8}$/', $id)) {
  out(['error' => 'Invalid shipment number'], 400);
}
if (!isset(read_json('shipments.json')[$id])) {
  out(['error' => 'Shipment not found'], 404);
}

$lat = filter_var($body['lat'] ?? null, FILTER_VALIDATE_FLOAT);
$lon = filter_var($body['lon'] ?? null, FILTER_VALIDATE_FLOAT);
if ($lat === false || $lon === false || abs($lat) > 90 || abs($lon) > 180) {
  out(['error' => 'Invalid location'], 400);
}
$speed = filter_var($body['speed'] ?? 0, FILTER_VALIDATE_FLOAT);

$pings = read_json('pings.json');
$pings[$id] = [
  'lat' => $lat,
  'lon' => $lon,
  'speed' => $speed === false ? 0 : $speed,
  'updated' => time(),
];
write_json('pings.json', $pings);
out(['ok' => true]);
