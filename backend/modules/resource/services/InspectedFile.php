<?php

declare(strict_types=1);

namespace backend\modules\resource\services;

/**
 * Facts about an uploaded file that were read from its bytes.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final readonly class InspectedFile
{
    public function __construct(
        public string $extension,
        public string $mime,
        public string $category,
        public int $size,
        public int $width = 0,
        public int $height = 0,
    ) {
    }
}
