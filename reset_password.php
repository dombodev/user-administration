<?php

require __DIR__ . '/config/bootstrap.php';

use Classes\Database;
use Classes\Flash;

// New db-object
$db = new Database();

$pass = (string) ($_POST['resetpassword'] ?? '');
$repass = (string) ($_POST['reresetpassword'] ?? '');
$reset_string = (string) ($_POST['reset_password'] ?? '');

// Select the user from the DB based on the reset_string passed as parameter in the form
$userForReset = $db->selectUserResetstring($reset_string);

if (!$userForReset) {
    Flash::set('invalid_reset_string');
    header('Location: index.php#formLogin');
    exit();
}

if ($pass !== $repass || strlen($pass) < 6) {
    header('Location: index.php?reset_password=' . urlencode($reset_string) . '#contact-section');
    exit();
}

// Same normalisation as register.php and logged.php, so the new password can be used to log in
$password_hashed = password_hash(Classes\Validator::trim($pass), PASSWORD_DEFAULT);

// Update the user password (this also clears the reset string)
$user_updated = $db->updateUserPassword($password_hashed, (int) $userForReset['id']);

if ($user_updated) {
    Flash::set('password_changed');
    header('Location: index.php#formLogin');
    exit();
}

Flash::set('unable_to_reset_pass');
header('Location: index.php#formLogin');
exit();
