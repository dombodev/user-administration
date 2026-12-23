<?php

require __DIR__ . '/config/bootstrap.php';

use Classes\AttemptLimit;
use Classes\Database;
use Classes\Flash;
use Classes\Mailer;
use Classes\Validator;

// New db-object
$db = new Database();

$email = Validator::trim((string) ($_POST['email'] ?? ''));

// Every request counts here, so nobody can flood someone else's inbox
$limit = new AttemptLimit($db, 'reset', $email);

if ($limit->isReached()) {
    Flash::set('too_many_attempts');
    header('Location: forgot_password.php');
    exit();
}
$limit->record();

// Check the email in the DB if exists
$user_exist = $email !== '' ? $db->selectUserFromDatabase($email) : [];

// Same answer for an unknown email, so the form can't be used to list accounts
if (!$user_exist) {
    Flash::set('reset_password');
    header('Location: index.php');
    exit();
}

// The database ignores accents and case when comparing, so what was typed may be someone else's
// address. The link goes only to the one on record.
$email = $user_exist['email'];

// Unguessable one-time token; it is cleared again when the password is changed
$reset_string = bin2hex(random_bytes(24));

//  Update the user reset_string in the DB
if (!$db->setUserResetString($reset_string, $email)) {
    Flash::set('db_fail');
    header('Location: index.php');
    exit();
}

$sent = Mailer::sendLink(
    $email,
    'Password reset',
    'Open the link to set a new password. It works once, for one hour.',
    'reset_password.php?reset_password=' . $reset_string
);

Flash::set($sent ? 'reset_password' : 'mail_fail');
header('Location: index.php');
exit();
