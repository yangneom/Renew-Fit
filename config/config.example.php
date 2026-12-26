<?php
// Copy this file to config/config.php and fill in your own database details.
// config.php is ignored by Git so that passwords are never committed.
return [
    'db' => [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => getenv('DB_PORT') ?: '3306',
        'name' => getenv('DB_NAME') ?: 'renewfit',
        'user' => getenv('DB_USER') ?: 'renewfit',
        'password' => getenv('DB_PASSWORD') ?: '',
    ],
    'timezone' => 'Asia/Manila',
];
