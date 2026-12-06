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

$code = strtoupper(preg_replace('/[^A-Z0-9]/', '', (string)($body['code'] ?? '')));
$shares = purge_expired(read_json('shares.json'));
if (!isset($shares[$code]) || $shares[$code]['owner'] !== $owner) {
  out(['error' => 'This code is no longer active. Tap Share location again.'], 404);
}

$lat = filter_var($body['lat'] ?? null, FILTER_VALIDATE_FLOAT);
$lon = filter_var($body['lon'] ?? null, FILTER_VALIDATE_FLOAT);
if ($lat === false || $lon === false || abs($lat) > 90 || abs($lon) > 180) {
  out(['error' => 'Invalid location'], 400);
}
$speed = filter_var($body['speed'] ?? 0, FILTER_VALIDATE_FLOAT);

$pings = read_json('pings.json');
$pings[$code] = [
  'lat' => $lat,
  'lon' => $lon,
  'speed' => $speed === false ? 0 : $speed,
  'updated' => time(),
];
write_json('pings.json', $pings);
write_json('shares.json', $shares);
out(['ok' => true]);
