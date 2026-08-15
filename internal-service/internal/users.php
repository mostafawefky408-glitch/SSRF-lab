<?php
// ملف فيه داتا وهمية عادي ملهوش لازمة
header('Content-Type: application/json');

echo json_encode([
    "users" => [
        ["id" => 1, "username" => "admin", "email" => "admin@gmeil.com", "role" => "admin"],
        ["id" => 2, "username" => "m.wefky", "email" => "mostafa@gmeil.com", "role" => "user"],
        ["id" => 3, "username" => "svc_backup", "email" => "backup@gmeil.com", "role" => "anything"]
    ]
]);
