<?php

namespace Classes;

/**
 * Profile pictures on disk: every upload is redrawn, so nothing but the image itself is kept
 */
class Picture
{
    private const MAX_SIDE = 1000;

    // A small file can hold a huge picture; GD needs about 5 bytes of memory per pixel
    private const MAX_PIXELS = 16000000;

    /**
     * Folder for uploads relative to the project root, with a slash at the end
     */
    public static function directory(): string
    {
        return rtrim(($_ENV['USER_IMAGES_DIR'] ?? '') ?: 'public/images/users', '/') . '/';
    }

    /**
     * True when the content of the file is a JPG, PNG or GIF; its name and extension prove nothing
     */
    public static function isSupported(string $file): bool
    {
        $info = @getimagesize($file);

        return $info && in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF], true);
    }

    /**
     * Save a smaller copy without the photo's hidden data, such as where it was taken.
     * Returns the path relative to the project root, or null when it can't be saved.
     */
    public static function store(string $file, int $user_id): ?string
    {
        $info = @getimagesize($file);

        if (!$info || $info[0] * $info[1] > self::MAX_PIXELS) {
            return null;
        }

        $image = @imagecreatefromstring((string) file_get_contents($file));

        if (!$image) {
            return null;
        }

        $is_jpeg = $info[2] === IMAGETYPE_JPEG;

        // Phones save a sideways photo plus a note to turn it; the note is lost here, so turn it now
        $orientation = $is_jpeg ? (@exif_read_data($file)['Orientation'] ?? 1) : 1;
        $angle = [3 => 180, 6 => -90, 8 => 90][$orientation] ?? 0;
        $image = $angle ? imagerotate($image, $angle, 0) : $image;

        $scale = min(1, self::MAX_SIDE / max(imagesx($image), imagesy($image)));
        $width = max(1, (int) round(imagesx($image) * $scale));
        $height = max(1, (int) round(imagesy($image) * $scale));

        $copy = imagecreatetruecolor($width, $height);
        imagealphablending($copy, false);
        imagesavealpha($copy, true);
        imagecopyresampled($copy, $image, 0, 0, 0, 0, $width, $height, imagesx($image), imagesy($image));

        // Own file name per upload: no clashes between users, and nothing user-typed ends up in a path
        $path = self::directory() . 'user_' . $user_id . '_' . bin2hex(random_bytes(6)) . ($is_jpeg ? '.jpg' : '.png');
        $target = dirname(__DIR__) . '/' . $path;
        $saved = $is_jpeg ? @imagejpeg($copy, $target, 85) : @imagepng($copy, $target);

        return $saved ? $path : null;
    }

    /**
     * Delete the pictures a user uploaded, except the one to keep
     */
    public static function deleteUploads(int $user_id, string $keep = ''): void
    {
        $root = dirname(__DIR__) . '/';

        foreach (glob($root . self::directory() . 'user_' . $user_id . '_*') ?: [] as $file) {
            if ($file !== $root . $keep) {
                unlink($file);
            }
        }
    }
}
