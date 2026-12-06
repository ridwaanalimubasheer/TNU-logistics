<?php
require __DIR__ . '/common.php';

$id = strtoupper(preg_replace('/\s+/', '', (string)($_GET['id'] ?? '')));
if (!preg_match('/^TNU\d{4,8}$/', $id)) {
  out(['error' => 'Invalid shipment number'], 400);
}
$s = read_json('shipments.json')[$id] ?? null;
if (!$s) {
  out(['error' => 'Shipment not found'], 404);
}
$p = read_json('pings.json')[$id] ?? null;

out([
  'id' => $id,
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
