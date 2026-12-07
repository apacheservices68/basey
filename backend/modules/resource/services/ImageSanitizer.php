<?php

declare(strict_types=1);

namespace backend\modules\resource\services;

/**
 * Re-encodes JPEGs so GPS/camera EXIF is dropped and the EXIF rotation is baked into the pixels.
 * Other formats are stored as uploaded (PNG/GIF/WebP rarely carry location data; GIF animation must survive).
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class ImageSanitizer
{
    private const JPEG_QUALITY = 90;

    /**
     * @return string path of the file to store (the input path when nothing had to change)
     */
    public function clean(string $path, InspectedFile $info): string
    {
        if ($info->mime !== 'image/jpeg' || !function_exists('imagecreatefromjpeg')) {
            return $path;
        }
        $image = @imagecreatefromjpeg($path);
        if ($image === false) {
            return $path;
        }
        $image = $this->orient($image, $this->orientation($path));
        $out = $path . '.clean';
        $ok = imagejpeg($image, $out, self::JPEG_QUALITY);
        imagedestroy($image);
        return $ok ? $out : $path;
    }

    private function orientation(string $path): int
    {
        $exif = function_exists('exif_read_data') ? @exif_read_data($path) : false;
        return is_array($exif) ? (int)($exif['Orientation'] ?? 1) : 1;
    }

    private function orient(\GdImage $image, int $orientation): \GdImage
    {
        $rotated = match ($orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => $image,
        };
        return $rotated instanceof \GdImage ? $rotated : $image;
    }
}
