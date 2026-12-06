<?php

declare(strict_types=1);

namespace common\components\pageblock;

use lib\single\ZyzHelpers;
use yii\helpers\Inflector;

/**
 * Turn the numeric region of a layout into a stable name taken from the layout info.ini.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class RegionKeyResolver
{
    private ?array $layouts = null;

    public function resolve(string $layout, int $region): string
    {
        $label = $this->regionsOf($layout)[$region] ?? '';
        $key = Inflector::slug((string)$label);
        # 12062026 Fall back to a numeric key when the layout no longer declares the region.
        return $key !== '' ? $key : 'region-' . $region;
    }

    private function regionsOf(string $layout): array
    {
        $this->layouts ??= (array)ZyzHelpers::getAvailableLayouts(false);
        return (array)($this->layouts[$layout]['regions'] ?? []);
    }
}
