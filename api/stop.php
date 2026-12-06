<?php
require __DIR__ . '/common.php';

$body = json_decode(file_get_contents('php://input'), true);
if (!is_array($body)) {
  $body = $_POST;
}

$code = strtoupper(preg_replace('/[^A-Z0-9]/', '', (string)($body['code'] ?? '')));
$secret = (string)($body['secret'] ?? '');
$shares = read_json('shares.json');

if (isset($shares[$code]) && hash_equals($shares[$code]['secret_hash'], hash('sha256', $secret))) {
  unset($shares[$code]);
  write_json('shares.json', $shares);

  $pings = read_json('pings.json');
  unset($pings[$code]);
  write_json('pings.json', $pings);
}
out(['ok' => true]);
