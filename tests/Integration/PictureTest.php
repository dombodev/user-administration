<?php

declare(strict_types=1);

namespace Tests\Integration;

use Classes\Picture;
use PHPUnit\Framework\TestCase;

class PictureTest extends TestCase
{
    private const USER = 999999;

    private string $file;
    private string $root;

    public function setUp(): void
    {
        $this->file = (string) tempnam(sys_get_temp_dir(), 'picture');
        $this->root = dirname(__DIR__, 2) . '/';
    }

    public function tearDown(): void
    {
        unlink($this->file);
        Picture::deleteUploads(self::USER);
    }

    public function testPhotoIsTurnedShrunkAndLosesItsHiddenData(): void
    {
        imagejpeg(imagecreatetruecolor(1600, 800), $this->file);

        // Orientation 6 (turn right), the way a phone writes it
        $exif = "Exif\0\0MM\0\x2A\0\0\0\x08\0\x01\x01\x12\0\x03\0\0\0\x01\0\x06\0\0\0\0\0\0";
        $jpeg = (string) file_get_contents($this->file);
        $segment = "\xFF\xE1" . pack('n', strlen($exif) + 2) . $exif;
        file_put_contents($this->file, substr($jpeg, 0, 2) . $segment . substr($jpeg, 2));
        $this->assertSame(6, exif_read_data($this->file)['Orientation']);

        $path = (string) Picture::store($this->file, self::USER);

        $this->assertSame([500, 1000], array_slice((array) getimagesize($this->root . $path), 0, 2));
        $this->assertStringNotContainsString('Exif', (string) file_get_contents($this->root . $path));
    }

    public function testOnlyPicturesAreSupported(): void
    {
        file_put_contents($this->file, '<?php echo 1;');
        $this->assertFalse(Picture::isSupported($this->file));

        imagepng(imagecreatetruecolor(10, 10), $this->file);
        $this->assertTrue(Picture::isSupported($this->file));
    }

    public function testANewUploadReplacesTheOldOne(): void
    {
        imagepng(imagecreatetruecolor(10, 10), $this->file);
        $old = (string) Picture::store($this->file, self::USER);
        $new = (string) Picture::store($this->file, self::USER);

        Picture::deleteUploads(self::USER, $new);

        $this->assertFileDoesNotExist($this->root . $old);
        $this->assertFileExists($this->root . $new);
    }
}
