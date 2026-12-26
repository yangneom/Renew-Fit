<?php
declare(strict_types=1);

// Every page includes this file first.
$root = dirname(__DIR__);

require $root . '/config/database.php';
require $root . '/src/helpers.php';
require $root . '/src/validation.php';
require $root . '/src/auth.php';
require $root . '/src/PlanRepository.php';
require $root . '/src/MemberRepository.php';

ini_set('display_errors', '0');

set_exception_handler(function (Throwable $error): void {
    error_log((string) $error);
    http_response_code(500);
    echo '<h1>Something went wrong</h1><p>Please check the database setup and the server log.</p>';
});

$configFile = $root . '/config/config.php';
$config = require is_file($configFile) ? $configFile : $root . '/config/config.example.php';

date_default_timezone_set($config['timezone']);

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
session_start();

$db = create_connection($config['db']);
$plans = new PlanRepository($db);
$members = new MemberRepository($db);
