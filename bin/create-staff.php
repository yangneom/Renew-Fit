<?php
declare(strict_types=1);

// Creates a staff account, or resets its password.
// Usage: php bin/create-staff.php <username> "<Full Name>"
if (PHP_SAPI !== 'cli') {
    exit('Run this from the command line.');
}
if ($argc < 3) {
    fwrite(STDERR, "Usage: php bin/create-staff.php <username> \"<Full Name>\"\n");
    exit(1);
}

require dirname(__DIR__) . '/src/bootstrap.php';

fwrite(STDOUT, 'New password (visible as you type): ');
$password = rtrim((string) fgets(STDIN), "\r\n");

$errors = validate_password($password, $password);
if ($errors) {
    fwrite(STDERR, $errors['password'] . "\n");
    exit(1);
}

$db->prepare(
    'INSERT INTO staff (username, full_name, password_hash) VALUES (?, ?, ?)
     ON DUPLICATE KEY UPDATE full_name = VALUES(full_name), password_hash = VALUES(password_hash)'
)->execute([$argv[1], $argv[2], password_hash($password, PASSWORD_DEFAULT)]);

echo "Staff account '{$argv[1]}' is ready.\n";
