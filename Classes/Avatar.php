<?php

namespace Classes;

class Avatar
{
    private const DEFAULT_IMAGE = 'public/images/users/default.png';

    /**
     * Web path of a user's picture, or the default one when the file is missing.
     * Older rows store "images/users/x.jpg", from before the files moved under public/.
     */
    public static function url(?string $image): string
    {
        $root = dirname(__DIR__) . '/';
        $image = ltrim((string) $image, '/');

        foreach ([$image, 'public/' . $image] as $candidate) {
            if ($image !== '' && is_file($root . $candidate)) {
                return '/' . $candidate;
            }
        }

        return '/' . self::DEFAULT_IMAGE;
    }
}
