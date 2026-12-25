<?php
if (PHP_SAPI !== 'cli') {
    exit("Run from the command line only.\n");
}

[, $email, $username, $password] = $argv + [null, null, null, null];

if (!$email || !$username || !$password || strlen($password) < 8) {
    exit("Usage: php database/create_admin.php email username password (min 8 characters)\n");
}

$GLOBALS['config'] = require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/Core/Database.php';

Database::run(
    "INSERT INTO users (username, email, hash_password, role)
     VALUES (:username, :email, :hash, 'admin')
     ON DUPLICATE KEY UPDATE hash_password = VALUES(hash_password), role = 'admin', is_blocked = 0",
    [
        'username' => $username,
        'email'    => mb_strtolower($email),
        'hash'     => password_hash($password, PASSWORD_DEFAULT),
    ]
);

echo "Admin '$email' is ready.\n";