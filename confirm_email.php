<?php

require __DIR__ . '/config/bootstrap.php';

use Classes\Auth;
use Classes\Database;
use Classes\Flash;

$db = new Database();

// The email link carries the token in the address, the form sends it back
$confirm_string = (string) ($_POST['token'] ?? $_GET['token'] ?? '');
$user = $db->selectUserConfirmString($confirm_string);

if (!$user) {
    Flash::set('invalid_confirm_string');
    header('Location: index.php#formLogin');
    exit();
}

// Mail scanners open links on their own, so opening the page isn't enough: a person presses the button
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $current_user = Auth::user($db);
    $page_title = 'Confirm your email';

    require_once 'resources/views/header.php';
    require_once 'resources/views/confirm-email.php';
    require_once 'resources/views/footer.php';
    exit();
}

$db->confirmUserEmail((int) $user['id']);

Flash::set('email_confirmed');
header('Location: index.php#formLogin');
exit();
