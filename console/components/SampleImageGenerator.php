<?php declare(strict_types=1);

namespace console\components;

use yii\helpers\FileHelper;

/**
 * Generates tiny solid-color PNG images (a few hundred bytes each) used as demo seed data.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class SampleImageGenerator
{
    # 12062026 Fixed palette keeps output deterministic: name => [r, g, b].
    private const PALETTE = [
        'red'    => [220, 53, 69],
        'green'  => [40, 167, 69],
        'blue'   => [0, 123, 255],
        'orange' => [253, 126, 20],
        'purple' => [111, 66, 193],
        'teal'   => [32, 201, 151],
    ];

    public function __construct(
        private readonly int $width = 64,
        private readonly int $height = 40,
    ) {
    }

    /**
     * Creates up to $count images in $dir, skipping files that already exist.
     *
     * @return string[] absolute paths of all images that exist after the call
     */
    public function generate(string $dir, int $count): array
    {
        FileHelper::createDirectory($dir);
        $paths = [];
        foreach (array_slice(self::PALETTE, 0, max(1, $count), true) as $name => $rgb) {
            $path = rtrim($dir, '/') . "/sample-{$name}.png";
            if (!is_file($path)) {
                $this->write($path, $rgb);
            }
            $paths[] = $path;
        }
        return $paths;
    }

    /**
     * @param int[] $rgb
     */
    private function write(string $path, array $rgb): void
    {
        $image = imagecreatetruecolor($this->width, $this->height);
        imagefill($image, 0, 0, imagecolorallocate($image, ...$rgb));
        imagepng($image, $path, 9);
        unset($image);
    }
}
