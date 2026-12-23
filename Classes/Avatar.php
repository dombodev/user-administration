<?php

namespace Classes;

class Avatar
{
    /**
     * Web path of a user's picture, or null when there is none or its file is missing.
     * Older rows store "images/users/x.jpg", from before the files moved under public/.
     */
    public static function url(?string $image): ?string
    {
        $root = dirname(__DIR__) . '/';
        $image = ltrim((string) $image, '/');

        foreach ([$image, 'public/' . $image] as $candidate) {
            if ($image !== '' && is_file($root . $candidate)) {
                return '/' . $candidate;
            }
        }

        return null;
    }

    /**
     * The picture, or the member's initials on one of four colours when there is no picture.
     * The name is always printed next to it, so screen readers skip the portrait itself.
     * @param array<mixed> $user
     */
    public static function html(array $user, string $class = ''): string
    {
        $url = self::url($user['image'] ?? null);

        if ($url !== null) {
            return '<img class="portrait ' . $class . '" src="' . $url . '" alt="">';
        }

        $colour = (int) ($user['id'] ?? 0) % 4;

        return '<span class="portrait portrait-initials portrait-colour-' . $colour . ' ' . $class . '"'
            . ' aria-hidden="true"><span>' . self::initials($user) . '</span></span>';
    }

    /**
     * @param array<mixed> $user
     */
    public static function initials(array $user): string
    {
        $initials = '';

        foreach (['firstName', 'lastName'] as $field) {
            // Names are stored HTML-escaped, so decode before cutting and escape again after
            $name = html_entity_decode((string) ($user[$field] ?? ''), ENT_QUOTES);
            $initials .= mb_strtoupper(mb_substr(trim($name), 0, 1));
        }

        return htmlspecialchars($initials ?: '?', ENT_QUOTES);
    }
}
