<?php

require __DIR__ . '/config/bootstrap.php';

use Classes\Auth;
use Classes\Database;
use Classes\Validator;

// New db-object
$db = new Database();

// Compare the session vs DB record
$user_exist = Auth::requireLogin($db);

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Auth::checkCsrf($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Invalid request');
}

$ajax_firstName = Validator::trim((string) ($_POST['firstName'] ?? ''));
$ajax_lastName = Validator::trim((string) ($_POST['lastName'] ?? ''));

if (
    $ajax_firstName === '' || $ajax_lastName === '' ||
    strlen($ajax_firstName) > 40 || strlen($ajax_lastName) > 40
) {
    http_response_code(422);
    exit('First and last name are required (40 characters at most)');
}

$now_t = date('Y-m-d H:i:s');

$db->updateUserDatabase($ajax_firstName, $ajax_lastName, $now_t, $user_exist['email']);

$_SESSION['firstName'] = $ajax_firstName;
$_SESSION['lastName'] = $ajax_lastName;
