<?php
require __DIR__ . '/common.php';
$c = cfg();

$code = strtoupper(preg_replace('/\s+/', '', (string)($_GET['code'] ?? '')));
if (!preg_match('/^[A-Z]{2,3}\d{1,4}$/', $code)) {
  out(['error' => 'Invalid flight code'], 400);
}
if ($c['flight_api_key'] === 'PUT_YOUR_KEY_HERE') {
  out(['error' => 'Flight data is not connected yet'], 500);
}

$url = $c['flight_api_url'] . '?' . http_build_query([
  'access_key' => $c['flight_api_key'],
  'flight_iata' => $code,
]);
$raw = @file_get_contents($url, false, stream_context_create(['http' => ['timeout' => 10]]));
if ($raw === false) {
  out(['error' => 'Flight service is unavailable. Try again shortly.'], 502);
}
$json = json_decode($raw, true);
$f = $json['data'][0] ?? null;
if (!$f) {
  out(['error' => 'Flight not found'], 404);
}

$live = $f['live'] ?? null;
out([
  'code' => $code,
  'status' => $f['flight_status'] ?? 'unknown',
  'from' => $f['departure']['iata'] ?? '',
  'to' => $f['arrival']['iata'] ?? '',
  'eta' => $f['arrival']['estimated'] ?? ($f['arrival']['scheduled'] ?? null),
  'live' => $live ? [
    'lat' => $live['latitude'],
    'lon' => $live['longitude'],
    'altitude' => $live['altitude'] ?? null,
    'speed' => $live['speed_horizontal'] ?? null,
    'heading' => $live['direction'] ?? 0,
    'updated' => $live['updated'] ?? null,
  ] : null,
]);
