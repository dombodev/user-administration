<?php

namespace Classes;

/**
 * One message that survives a redirect and is shown once
 */
class Flash
{
    private const MESSAGES = [
        'restricted'           => ['error', 'Log in to open that page.'],
        'error_incorrect_data' => ['error', 'Enter your email and password to log in.'],
        'error_credentials'    => ['error', 'That email and password don\'t match. Check both and try again.'],
        'too_many_attempts'    => ['error', 'Too many attempts. Wait 15 minutes and try again.'],
        'incorrect_data'       => ['error', 'Some fields are missing or not valid. Check the form and try again.'],
        'user_exist'           => ['error', 'That email is already registered. Log in instead.'],
        'db_fail'              => ['error', 'That could not be saved. Try again in a moment.'],
        'mail_fail'            => ['error', 'The reset email could not be sent. Try again later.'],
        'invalid_reset_string' => ['error', 'That reset link no longer works. Request a new one.'],
        'unable_to_reset_pass' => ['error', 'The password could not be changed. Try again.'],
        'password_invalid'     => ['error', 'Enter the same password twice, at least 6 characters.'],
        'confirm_mail_fail'    => ['error', 'The confirmation email could not be sent. Log in later to get a new one.'],
        'email_unconfirmed'    => ['error', 'Confirm your email first. We sent you a new link, it works for 24 hours.'],
        'invalid_confirm_string' => ['error', 'That confirmation link no longer works. Log in to get a new one.'],
        'email_confirmed'      => ['success', 'Email confirmed. Log in to cast your vote.'],
        'reset_password'       => ['success', 'If that email is registered, a link is coming. It works for one hour.'],
        'password_changed'     => ['success', 'Password changed. Log in with the new one.'],
        'profile_created'      => ['success', 'You are registered. Open the link we emailed you, then log in.'],
        'profile_deleted'      => ['success', 'Your profile is deleted.'],
        'delete_fail'          => ['error', 'The profile could not be deleted. Try again.'],
        'name_invalid'         => ['error', 'Enter a first and a last name, 40 characters at most each.'],
        'name_saved'           => ['success', 'Name saved.'],
        'img_size_err'         => ['error', 'That file is too large. Choose a picture up to 1.9 MB.'],
        'img_type_err'         => ['error', 'That file is not a JPG, PNG or GIF picture.'],
        'img_fail'             => ['error', 'The picture could not be saved. Try a smaller one.'],
        'img_success'          => ['success', 'Picture updated.'],
        'admin_only'           => ['error', 'Only administrators can open that page.'],
        'member_saved'         => ['success', 'Member saved.'],
        'member_deleted'       => ['success', 'Member deleted.'],
        'member_missing'       => ['error', 'That member could not be found.'],
        'logout'               => ['success', 'You are logged out.'],
    ];

    public static function set(string $code): void
    {
        $_SESSION['flash'] = $code;
    }

    public static function text(string $code): string
    {
        return self::MESSAGES[$code][1] ?? '';
    }

    /**
     * The waiting message, removed as it is read
     * @return array{type: string, text: string}|null
     */
    public static function pull(): ?array
    {
        $message = self::MESSAGES[$_SESSION['flash'] ?? ''] ?? null;
        unset($_SESSION['flash']);

        return $message ? ['type' => $message[0], 'text' => $message[1]] : null;
    }
}
