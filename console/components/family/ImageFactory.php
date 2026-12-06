<?php

declare(strict_types=1);

namespace console\components\family;

use yii\helpers\FileHelper;

/**
 * Generates light random cover images: a two colour gradient with translucent shapes (never one flat colour).
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class ImageFactory
{
    public function __construct(
        private readonly int $width = 640,
        private readonly int $height = 360,
        private readonly int $quality = 55,
    ) {
    }

    /**
     * @return string[] file names relative to $dir, e.g. "img-01.jpg"
     */
    public function generate(string $dir, int $count): array
    {
        FileHelper::createDirectory($dir);
        $names = [];
        for ($i = 1; $i <= $count; $i++) {
            $name = sprintf('img-%02d.jpg', $i);
            if (!is_file("$dir/$name")) {
                $this->draw($i, "$dir/$name");
            }
            $names[] = $name;
        }
        return $names;
    }

    private function draw(int $seed, string $path): void
    {
        # 12062026 Fixed seed per image keeps the output reproducible between runs.
        mt_srand(7000 + $seed);
        $img = imagecreatetruecolor($this->width, $this->height);
        $hue = mt_rand(0, 359);
        $top = $this->hsl($hue, 0.7, 0.62);
        $bottom = $this->hsl(($hue + mt_rand(50, 140)) % 360, 0.75, 0.42);
        for ($y = 0; $y < $this->height; $y++) {
            $t = $y / ($this->height - 1);
            $row = imagecolorallocate($img, ...array_map(static fn ($a, $b) => (int)($a + ($b - $a) * $t), $top, $bottom));
            imageline($img, 0, $y, $this->width, $y, $row);
        }
        imagealphablending($img, true);
        for ($s = 0, $n = mt_rand(5, 9); $s < $n; $s++) {
            $shape = $this->hsl(mt_rand(0, 359), 0.6, mt_rand(45, 85) / 100);
            $color = imagecolorallocatealpha($img, ...$shape, ...[mt_rand(70, 110)]);
            imagefilledellipse($img, mt_rand(0, $this->width), mt_rand(0, $this->height), mt_rand(60, 320), mt_rand(60, 240), $color);
        }
        imagejpeg($img, $path, $this->quality);
        unset($img);
    }

    /**
     * @return int[] [r, g, b]
     */
    private function hsl(int $h, float $s, float $l): array
    {
        $c = (1 - abs(2 * $l - 1)) * $s;
        $x = $c * (1 - abs(fmod($h / 60, 2) - 1));
        $m = $l - $c / 2;
        [$r, $g, $b] = match (intdiv($h, 60) % 6) {
            0 => [$c, $x, 0], 1 => [$x, $c, 0], 2 => [0, $c, $x],
            3 => [0, $x, $c], 4 => [$x, 0, $c], default => [$c, 0, $x],
        };
        return [(int)(($r + $m) * 255), (int)(($g + $m) * 255), (int)(($b + $m) * 255)];
    }
}
