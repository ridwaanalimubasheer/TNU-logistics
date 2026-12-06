<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function cfg() {
  return require __DIR__ . '/config.php';
}
function out($data, $code = 200) {
  http_response_code($code);
  echo json_encode($data);
  exit;
}
function data_path($name) {
  $dir = cfg()['data_dir'];
  if (!is_dir($dir)) {
    mkdir($dir, 0750, true);
  }
  return $dir . '/' . $name;
}
function read_json($name) {
  $p = data_path($name);
  if (!file_exists($p)) {
    return [];
  }
  $d = json_decode(file_get_contents($p), true);
  return is_array($d) ? $d : [];
}
function write_json($name, $data) {
  file_put_contents(data_path($name), json_encode($data), LOCK_EX);
}
// Returns an id for the driver whose token matches, or null.
function driver_id($token) {
  foreach (cfg()['driver_tokens'] as $t) {
    if (hash_equals($t, $token)) {
      return hash('sha256', $t);
    }
  }
  return null;
}
// Removes codes whose time has run out.
function purge_expired($shares) {
  $now = time();
  foreach ($shares as $code => $share) {
    if ($share['expires'] < $now) {
      unset($shares[$code]);
    }
  }
  return $shares;
}
