<?php

namespace Classes;

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

/**
 * Emails with one link in them: password reset and email confirmation
 */
class Mailer
{
    /**
     * @param string $page the page the link opens, with its token
     * @return bool false when the mail server refused the message
     */
    public static function sendLink(string $email, string $subject, string $text, string $page): bool
    {
        $link = rtrim($_ENV['APP_URL'] ?? '', '/') . '/' . $page;

        // Without mail settings in .env (local development) the link goes to the error log instead of an inbox
        if (empty($_ENV['MAIL_HOST'])) {
            error_log($subject . ' link for ' . $email . ': ' . $link);
            return true;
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
            $mail->setFrom(
                $_ENV['MAIL_FROM_ADDRESS'] ?? 'no-reply@example.test',
                $_ENV['APP_NAME'] ?? 'User Administration'
            );
            $mail->addAddress($email);

            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body =
            '<html>
                <head>
                    <title>' . $subject . '</title>
                </head>
                <body>
                    <p>' . $text . '</p>
                    <a href="' . htmlspecialchars($link, ENT_QUOTES) . '">' . $subject . '</a>
                </body>
            </html>';
            $mail->AltBody = $text . ' ' . $link;

            $mail->send();
        } catch (Exception $e) {
            error_log($subject . ' mail could not be sent: ' . $mail->ErrorInfo);
            return false;
        }

        return true;
    }

    /**
     * Start an email confirmation: store a new token and send its link
     */
    public static function sendConfirmation(Database $db, string $email): bool
    {
        $confirm_string = bin2hex(random_bytes(24));
        $db->setUserConfirmString($confirm_string, $email);

        return self::sendLink(
            $email,
            'Confirm your email',
            'You registered with this address. Open the link within 24 hours to confirm it. '
                . 'If it wasn\'t you, ignore this email.',
            'confirm_email.php?token=' . $confirm_string
        );
    }
}
