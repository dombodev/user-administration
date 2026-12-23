<?php

namespace Classes;

class Auth
{
    /**
     * The logged-in user's database row, or an empty array.
     * The session token must match the one stored for that user at login.
     * @return array<mixed>
     */
    public static function user(Database $db): array
    {
        $email = $_SESSION['email'] ?? '';
        $token = $_SESSION['logged'] ?? '';

        if ($email === '' || $token === '') {
            return [];
        }

        $user = $db->selectUserFromDatabase($email);

        if (!$user || !hash_equals((string) $user['logged'], (string) $token)) {
            return [];
        }

        return $user;
    }

    /**
     * Same as user(), but ends the session and redirects home when nobody is logged in.
     * @return array<mixed>
     */
    public static function requireLogin(Database $db): array
    {
        $user = self::user($db);

        if (!$user) {
            self::endSession();
            Flash::set('restricted');
            header('Location: index.php');
            exit();
        }

        return $user;
    }

    /**
     * Same as requireLogin(), but members who are not administrators are sent home, still logged in.
     * @return array<mixed>
     */
    public static function requireAdmin(Database $db): array
    {
        $user = self::requireLogin($db);

        if (!$user['is_admin']) {
            Flash::set('admin_only');
            header('Location: index.php');
            exit();
        }

        return $user;
    }

    /**
     * Log out: drop everything in the session, keep an empty one for the next message
     */
    public static function endSession(): void
    {
        session_unset();
        session_regenerate_id(true);
    }

    /**
     * Per-session token that every state-changing request has to send back
     */
    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function checkCsrf(?string $token): bool
    {
        return is_string($token)
            && !empty($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }
}
