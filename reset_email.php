<?php

require __DIR__ . '/config/bootstrap.php';

use Classes\AttemptLimit;
use Classes\Database;
use Classes\Flash;
use Classes\Validator;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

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

$reset_link = rtrim($_ENV['APP_URL'] ?? '', '/') . '/reset_password.php?reset_password=' . $reset_string;

// Without mail settings in .env (local development) the link goes to the error log instead of an inbox
if (empty($_ENV['MAIL_HOST'])) {
    error_log('Password reset link for ' . $email . ': ' . $reset_link);
    Flash::set('reset_password');
    header('Location: index.php');
    exit();
}

// Instantiation and passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->isSMTP();
    $mail->Host       = $_ENV['MAIL_HOST'];
    $mail->Port       = (int) ($_ENV['MAIL_PORT'] ?? 587);
    $mail->SMTPAuth   = !empty($_ENV['MAIL_USERNAME']);
    $mail->Username   = $_ENV['MAIL_USERNAME'] ?? '';
    $mail->Password   = $_ENV['MAIL_PASSWORD'] ?? '';
    if (!empty($_ENV['MAIL_ENCRYPTION'])) {
        $mail->SMTPSecure = $_ENV['MAIL_ENCRYPTION'];   // tls | ssl
    } else {
        $mail->SMTPAutoTLS = false;                      // plain local catcher, e.g. Mailpit
    }

    //Recipients
    $mail->setFrom($_ENV['MAIL_FROM_ADDRESS'] ?? 'no-reply@example.test', $_ENV['APP_NAME'] ?? 'User Administration');
    $mail->addAddress($email);

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Reset your password';
    $mail->Body =
    '<html>
        <head>
            <title>Reset your password</title>
        </head>
        <body>
            <p>Click the link to reset your password. It works once, for one hour:</p>
            <a href="' . htmlspecialchars($reset_link, ENT_QUOTES) . '">Reset Password</a>
        </body>
    </html>';
    $mail->AltBody = 'Open this link within one hour to reset your password: ' . $reset_link;

    $mail->send();
} catch (Exception $e) {
    error_log('Reset mail could not be sent: ' . $mail->ErrorInfo);
    Flash::set('mail_fail');
    header('Location: index.php');
    exit();
}

Flash::set('reset_password');
header('Location: index.php');
exit();
