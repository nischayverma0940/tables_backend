<?php

file_put_contents(
    __DIR__ . '/hit.log',
    date('c') . ' ' . $_SERVER['REQUEST_URI'] . PHP_EOL,
    FILE_APPEND
);

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$request = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

switch ($request) {
    case 'health':
        require __DIR__ . '/../src/api/health.php';
        break;

    case 'db-test':
        require __DIR__ . '/../src/api/db-test.php';
        break;
    
    case 'snapshots':
        require __DIR__ . '/../src/api/snapshots.php';
        break;

    default:
        http_response_code(404);
        echo json_encode(["error" => "Route not found"]);
}
