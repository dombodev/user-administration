<?php

require __DIR__ . '/config/bootstrap.php';

use Classes\Auth;
use Classes\Database;
use Classes\Flash;
use Classes\Validator;

// New db-object
$db = new Database();

// index.js sends the form with AJAX; without JavaScript the browser posts it and is redirected back
$is_ajax = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';

// A redirect to the login page would look like a successful save to the script
if ($is_ajax && !Auth::user($db)) {
    http_response_code(401);
    exit(Flash::text('restricted'));
}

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
    mb_strlen($ajax_firstName) > 40 || mb_strlen($ajax_lastName) > 40
) {
    if (!$is_ajax) {
        Flash::set('name_invalid');
        header('Location: profile_edit.php');
        exit();
    }
    http_response_code(422);
    exit(Flash::text('name_invalid'));
}

$now_t = date('Y-m-d H:i:s');

$db->updateUserDatabase($ajax_firstName, $ajax_lastName, $now_t, $user_exist['email']);

$_SESSION['firstName'] = $ajax_firstName;
$_SESSION['lastName'] = $ajax_lastName;

if (!$is_ajax) {
    Flash::set('name_saved');
    header('Location: profile_edit.php');
    exit();
}

echo Flash::text('name_saved');
