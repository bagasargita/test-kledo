<?php
require 'solution.class.php';

$s = new Solution();

// Load payload from JSON file
$payload = json_decode(file_get_contents('payload.json'), true);
$result = $s->handle($payload);

echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);