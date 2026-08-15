<?php
header('Content-Type: application/json');

echo json_encode([
    "database" => [
        "host" => "db-internal.local",
        "user" => "root",
        "password" => "Sup3rS3cr3tDBPass!"
    ],
    "aws_access_key" => "AKIAFAKEEXAMPLE12345",
    "internal_api_token" => "isec_live_51H8xj2KfakeToken9x8"
]);