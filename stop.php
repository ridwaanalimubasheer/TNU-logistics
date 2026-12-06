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
$shares = read_json('shares.json');
if (isset($shares[$code]) && $shares[$code]['owner'] === $owner) {
  unset($shares[$code]);
  write_json('shares.json', $shares);

  $pings = read_json('pings.json');
  unset($pings[$code]);
  write_json('pings.json', $pings);
}
out(['ok' => true]);
