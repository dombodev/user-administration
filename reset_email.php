<?php

require __DIR__ . '/config/bootstrap.php';

use Classes\Database;
use Classes\Flash;
use Classes\Validator;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// New db-object
$db = new Database();

$email = Validator::trim((string) ($_POST['email'] ?? ''));

// Check the email in the DB if exists
$user_exist = $email !== '' ? $db->selectUserFromDatabase($email) : [];

if (!$user_exist) {
    Flash::set('mailNotFound');
    header('Location: index.php');
    exit();
}

// Unguessable one-time token; it is cleared again when the password is changed
$reset_string = bin2hex(random_bytes(24));

//  Update the user reset_string in the DB
if (!$db->setUserResetString($reset_string, $email)) {
    Flash::set('db_fail');
    header('Location: index.php');
    exit();
}

$reset_link = rtrim($_ENV['APP_URL'] ?? '', '/') . '/index.php?reset_password=' . $reset_string . '#contact-section';

// Without mail settings in .env (local development) the link goes to the error log instead of an inbox
if (empty($_ENV['MAIL_HOST'])) {
    error_log('Password reset link for ' . $email . ': ' . $reset_link);
    Flash::set('reset_password');
    header('Location: index.php#home-section');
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
            <p>Click the link to reset your password:</p>
            <a href="' . htmlspecialchars($reset_link, ENT_QUOTES) . '">Reset Password</a>
        </body>
    </html>';
    $mail->AltBody = 'Open this link to reset your password: ' . $reset_link;

    $mail->send();
} catch (Exception $e) {
    error_log('Reset mail could not be sent: ' . $mail->ErrorInfo);
    Flash::set('mail_fail');
    header('Location: index.php');
    exit();
}

Flash::set('reset_password');
header('Location: index.php#home-section');
exit();
