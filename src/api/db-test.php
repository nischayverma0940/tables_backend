<?php
require __DIR__ . '/../config/database.php';

echo json_encode([
    "status" => "ok",
    "db" => "connected"
]);
