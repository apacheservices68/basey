<?php

declare(strict_types=1);

namespace backend\modules\resource\services;

use backend\modules\resource\models\Resource;

/**
 * Crops (and rotates by 90 degree steps) an image on the server and stores the result as a NEW resource,
 * so the original and every article that already uses it stay untouched.
 *
 * # 12072026 Done in PHP, not in the browser: the storage domain has no CORS headers, so a canvas would be tainted.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class ImageCropper
{
    private const MAX_SIDE = 6000;

    public function __construct(
        private readonly ResourceStorage $storage = new LocalResourceStorage(),
        private readonly ResourceUploader $uploader = new ResourceUploader(),
    ) {
    }

    /**
     * @param array{x:float,y:float,width:float,height:float,rotate:int} $box in pixels of the image after rotation
     * @throws UploadRejected
     */
    public function crop(Resource $source, array $box): Resource
    {
        if ($source->type !== 'image') {
            throw new UploadRejected('Chỉ cắt được ảnh.');
        }
        $extension = strtolower(pathinfo($source->path, PATHINFO_EXTENSION));
        $cropped = $this->render($this->storage->path($source->path), $extension, $box);
        $tmp = tempnam(sys_get_temp_dir(), 'rs');
        try {
            $this->save($cropped, $tmp, $extension);
            $info = new InspectedFile($extension, $this->mimeOf($extension), 'image', (int)filesize($tmp), imagesx($cropped), imagesy($cropped));
            $model = $this->uploader->register($tmp, $info, $source->name . '-crop');
            $model->updateAttributes(['name' => $source->name . ' (crop)', 'alt' => $source->alt]);
            return $model;
        } finally {
            @unlink($tmp);
        }
    }

    /**
     * Rotates then cuts; public so the geometry can be tested without a database.
     *
     * @param array{x:float,y:float,width:float,height:float,rotate:int} $box
     * @throws UploadRejected
     */
    public function render(string $path, string $extension, array $box): \GdImage
    {
        return $this->cut($this->rotate($this->open($path, $extension), (int)$box['rotate']), $box);
    }

    private function open(string $path, string $extension): \GdImage
    {
        $image = match ($extension) {
            'jpg', 'jpeg' => @imagecreatefromjpeg($path),
            'png' => @imagecreatefrompng($path),
            'gif' => @imagecreatefromgif($path),
            'webp' => @imagecreatefromwebp($path),
            default => false,
        };
        return $image instanceof \GdImage ? $image : throw new UploadRejected('Không đọc được ảnh gốc.');
    }

    private function rotate(\GdImage $image, int $degrees): \GdImage
    {
        $degrees = (($degrees % 360) + 360) % 360;
        if ($degrees === 0) {
            return $image;
        }
        # 12072026 Cropper rotates clockwise, GD counter-clockwise.
        $rotated = imagerotate($image, -$degrees, 0);
        return $rotated instanceof \GdImage ? $rotated : $image;
    }

    private function cut(\GdImage $image, array $box): \GdImage
    {
        $w = imagesx($image);
        $h = imagesy($image);
        $x = max(0, min((int)round($box['x']), $w - 1));
        $y = max(0, min((int)round($box['y']), $h - 1));
        $cw = max(1, min((int)round($box['width']), $w - $x, self::MAX_SIDE));
        $ch = max(1, min((int)round($box['height']), $h - $y, self::MAX_SIDE));
        imagealphablending($image, false);
        imagesavealpha($image, true);
        $out = imagecrop($image, ['x' => $x, 'y' => $y, 'width' => $cw, 'height' => $ch]);
        return $out instanceof \GdImage ? $out : throw new UploadRejected('Vùng cắt không hợp lệ.');
    }

    private function save(\GdImage $image, string $file, string $extension): void
    {
        imagesavealpha($image, true);
        $ok = match ($extension) {
            'jpg', 'jpeg' => imagejpeg($image, $file, 90),
            'png' => imagepng($image, $file),
            'gif' => imagegif($image, $file),
            default => imagewebp($image, $file, 90),
        };
        $ok || throw new UploadRejected('Không lưu được ảnh đã cắt.');
    }

    private function mimeOf(string $extension): string
    {
        return match ($extension) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            default => 'image/webp',
        };
    }
}
