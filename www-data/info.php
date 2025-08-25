<?php

// 1. Create a DateTimeZone object for your location
$timezone = new DateTimeZone('Asia/Manila');

// 2. Create a DateTime object for the current moment in that timezone
$date = new DateTime('now', $timezone);

$data=[
'name' => 'percy',
'date' => $date->format("Y-m-d H:i:s A")
];

header('Content-Type: application/json; charset=utf-8');
echo json_encode($data);
