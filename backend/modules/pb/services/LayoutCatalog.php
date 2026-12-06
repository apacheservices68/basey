<?php

declare(strict_types=1);

namespace backend\modules\pb\services;

use common\components\pageblock\RegionKeyResolver;
use lib\single\ZyzHelpers;

/**
 * Read-only view on the layouts declared by template info.ini files.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class LayoutCatalog
{
    private ?array $layouts = null;
    private readonly RegionKeyResolver $keys;

    public function __construct()
    {
        $this->keys = new RegionKeyResolver();
    }

    # 12062026 id => display name, used by dropdowns.
    public function names(): array
    {
        return (array)ZyzHelpers::getAvailableLayouts(true);
    }

    public function regions(string $layout): array
    {
        $list = [];
        foreach ((array)($this->all()[$layout]['regions'] ?? []) as $id => $label) {
            $list[] = ['id' => (int)$id, 'key' => $this->keys->resolve($layout, (int)$id), 'label' => (string)$label];
        }
        return $list;
    }

    public function regionLabel(string $layout, int $region): string
    {
        return (string)($this->all()[$layout]['regions'][$region] ?? ('#' . $region));
    }

    public function types(string $layout): array
    {
        return array_values((array)($this->all()[$layout]['types'] ?? []));
    }

    # 12062026 Everything the page builder JS needs to switch layouts without a round trip.
    public function clientConfig(): array
    {
        $config = [];
        foreach ($this->names() as $id => $name) {
            $config[$id] = ['name' => $name, 'regions' => $this->regions((string)$id), 'types' => $this->types((string)$id)];
        }
        return $config;
    }

    private function all(): array
    {
        return $this->layouts ??= (array)ZyzHelpers::getAvailableLayouts(false);
    }
}
