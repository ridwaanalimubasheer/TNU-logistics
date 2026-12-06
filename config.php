<?php
// Keep the real key here, on the server only. Never put it in index.html.
return [
  'flight_api_key' => getenv('FLIGHT_API_KEY') ?: 'PUT_YOUR_KEY_HERE',
  'flight_api_url' => 'https://api.aviationstack.com/v1/flights',
  // One token per driver. Give each driver a different token and change these values.
  'driver_tokens'  => ['CHANGE-THIS-TOKEN-1', 'CHANGE-THIS-TOKEN-2'],
  'data_dir'       => __DIR__ . '/data',
];
