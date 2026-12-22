<?php

require __DIR__ . '/config/bootstrap.php';

use Classes\User;
use Classes\Validator;

$required = ['firstName', 'lastName', 'email_reg', 'password_reg', 'repassword'];

foreach ($required as $field) {
    if (empty($_POST[$field]) || !is_string($_POST[$field])) {
        header("Location: index.php?url_action=incorrect_data#contact-section");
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
    strlen($firstName) > 40 ||
    strlen($lastName) > 40 ||
    strlen($email_reg) > 40
) {
    header("Location: index.php?url_action=incorrect_data#contact-section");
    exit();
}

// Instance of the class User
$user = new User($firstName, $lastName, $email_reg, $password_reg);

// Create the DB table if not exist
if (!$user->databaseExist()) {
    $user->createDatabase();
}

if ($user->userExist($email_reg)) {
    header("Location: index.php?url_action=user_exist#contact-section");
    exit();
}

// Save the new user
$user_created = $user->userCreate($firstName, $lastName, $email_reg, $password_reg);

$message = $user_created ? 'profile_created' : 'db_fail';
header("Location: index.php?url_action=" . $message . "#home-section");
exit();
