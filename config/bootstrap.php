<?php

// The session cookie is unreadable from JavaScript and not sent on cross-site POSTs
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

require __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->safeLoad(); // In Docker there is no .env file: compose.yaml passes the settings in

// Errors are shown on screen in development only; everywhere else they go to the log
$is_dev = in_array(strtolower($_ENV['APP_ENV'] ?? ''), ['dev', 'development', 'local'], true);

ini_set('display_errors', $is_dev ? '1' : '0');
ini_set('display_startup_errors', $is_dev ? '1' : '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);
