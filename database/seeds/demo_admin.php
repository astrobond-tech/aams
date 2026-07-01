<?php

require_once __DIR__ . '/../../config/database.php';

$password = 'admin123';
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$db = Database::connect();

$db->exec(
    "INSERT INTO roles (id, name, description)
     VALUES (1, 'Admin', 'System administrator')
     ON DUPLICATE KEY UPDATE name = VALUES(name), description = VALUES(description)"
);

$stmt = $db->prepare(
    "INSERT INTO users (id, role_id, username, email, password_hash, first_name, last_name, phone, status)
     VALUES (1, 1, 'admin', 'admin@aams.local', :password_hash, 'Demo', 'Admin', '01700000000', 'active')
     ON DUPLICATE KEY UPDATE
        role_id = VALUES(role_id),
        email = VALUES(email),
        password_hash = VALUES(password_hash),
        first_name = VALUES(first_name),
        last_name = VALUES(last_name),
        phone = VALUES(phone),
        status = VALUES(status)"
);
$stmt->execute([':password_hash' => $passwordHash]);

echo "Demo admin user ready.\n";
echo "Username: admin\n";
echo "Password: admin123\n";
