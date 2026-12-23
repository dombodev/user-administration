<?php

require __DIR__ . '/config/bootstrap.php';

use Classes\AttemptLimit;
use Classes\Flash;
use Classes\Mailer;
use Classes\User;
use Classes\Validator;

$required = ['firstName', 'lastName', 'email_reg', 'password_reg', 'repassword'];

foreach ($required as $field) {
    if (empty($_POST[$field]) || !is_string($_POST[$field])) {
        Flash::set('incorrect_data');
        header('Location: index.php#register');
        exit();
    }
}

$firstName = Validator::trim($_POST['firstName']);
$lastName = Validator::trim($_POST['lastName']);
$email_reg = Validator::trim($_POST['email_reg']);
$password_reg = Validator::trim($_POST['password_reg']);
$repassword = Validator::trim($_POST['repassword']);

// The browser checks the same rules, but the server has the final word
if (
    !Validator::validateEmail($email_reg) ||
    $password_reg !== $repassword ||
    strlen($password_reg) < 6 ||
    mb_strlen($firstName) > 40 ||
    mb_strlen($lastName) > 40 ||
    strlen($email_reg) > 40
) {
    Flash::set('incorrect_data');
    header('Location: index.php#register');
    exit();
}

// Instance of the class User
$user = new User($firstName, $lastName, $email_reg, $password_reg);

if ($user->userExist($email_reg)) {
    Flash::set('user_exist');
    header('Location: index.php#register');
    exit();
}

// Each registration sends an email to an address nobody has checked yet, so one visitor gets only a few
$limit = new AttemptLimit($user, 'register', '');

if ($limit->isReached()) {
    Flash::set('too_many_attempts');
    header('Location: index.php#register');
    exit();
}
$limit->record();

// Save the new user
try {
    $user_created = $user->userCreate($firstName, $lastName, $email_reg, $password_reg);
} catch (PDOException $e) {
    // 23000: the same email was registered between the check above and this insert
    if ($e->getCode() !== '23000') {
        throw $e;
    }
    Flash::set('user_exist');
    header('Location: index.php#register');
    exit();
}

if (!$user_created) {
    Flash::set('db_fail');
} elseif (Mailer::sendConfirmation($user, $email_reg)) {
    Flash::set('profile_created');
} else {
    Flash::set('confirm_mail_fail');
}

header('Location: index.php');
exit();
