<?php
require __DIR__ . '/common.php';

$code = strtoupper(preg_replace('/[^A-Z0-9]/', '', (string)($_GET['code'] ?? '')));
if (!preg_match('/^[A-Z0-9]{4,10}$/', $code)) {
  out(['error' => 'Enter a valid tracking code.'], 400);
}

$share = purge_expired(read_json('shares.json'))[$code] ?? null;
if (!$share) {
  out(['error' => 'This code is not active. Ask the driver for a new one.'], 404);
}

$s = read_json('shipments.json')[$share['shipment']] ?? null;
if (!$s) {
  out(['error' => 'Shipment not found'], 404);
}
$p = read_json('pings.json')[$code] ?? null;

out([
  'from' => $s['from'],
  'to' => $s['to'],
  'fromPos' => [(float)$s['fromLat'], (float)$s['fromLon']],
  'toPos' => [(float)$s['toLat'], (float)$s['toLon']],
  'position' => $p ? [
    'lat' => $p['lat'],
    'lon' => $p['lon'],
    'speed' => $p['speed'],
    'updated' => $p['updated'],
  ] : null,
]);
