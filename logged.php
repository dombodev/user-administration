<?php

require __DIR__ . '/config/bootstrap.php';

use Classes\AttemptLimit;
use Classes\Database;
use Classes\Flash;
use Classes\Mailer;
use Classes\Validator;

// New db object
$db = new Database();

if (empty($_POST['email_login']) || empty($_POST['password_login'])) {
    // Direct page access attempt
    Flash::set('error_incorrect_data');
    header('Location: index.php');
    exit();
}

$email_login = Validator::trim($_POST['email_login']);
$password_login = Validator::trim($_POST['password_login']);

// Slow down password guessing: a few tries per email and visitor, then a pause
$limit = new AttemptLimit($db, 'login', $email_login);

if ($limit->isReached()) {
    Flash::set('too_many_attempts');
    header('Location: index.php');
    exit();
}

// Check if we have record with that email
$rec_exist = $db->selectUserFromDatabase($email_login);

// Same answer for an unknown email and a wrong password, so the form can't be used to list accounts
if (!$rec_exist || !password_verify($password_login, $rec_exist['password'])) {
    $limit->record();
    Flash::set('error_credentials');
    header('Location: index.php');
    exit();
}

$limit->clear();

// The password is right, but nobody has shown yet that the address is theirs: send a new link
if (!$rec_exist['email_confirmed_at']) {
    $confirm_limit = new AttemptLimit($db, 'confirm', $rec_exist['email']);

    if ($confirm_limit->isReached()) {
        Flash::set('too_many_attempts');
    } else {
        $confirm_limit->record();
        $sent = Mailer::sendConfirmation($db, $rec_exist['email']);
        Flash::set($sent ? 'email_unconfirmed' : 'confirm_mail_fail');
    }
    header('Location: index.php');
    exit();
}

// New session id on login, so an id planted before login is useless afterwards
session_regenerate_id(true);

$_SESSION['id'] = $rec_exist['id'];
$_SESSION['email'] = $rec_exist['email'];
$_SESSION['firstName'] = $rec_exist['firstName'];
$_SESSION['lastName'] = $rec_exist['lastName'];
$_SESSION['logged'] = bin2hex(random_bytes(20));

$db->setUserLogged($email_login, $_SESSION['logged']);
header("Location: profile.php");
exit();
