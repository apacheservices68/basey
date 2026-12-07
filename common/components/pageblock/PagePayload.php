<?php

declare(strict_types=1);

namespace common\components\pageblock;

use common\components\feed\FeedReader;

/**
 * A page of the page builder as plain JSON for a frontend written in any language:
 * the page record plus its blocks grouped by region, block params already decoded (no PHP serialize left).
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class PagePayload
{
    private const PAGE_FIELDS = ['id', 'slug', 'name', 'title', 'description', 'keywords', 'layout', 'display_type', 'lang', 'allow_index', 'allow_follow', 'cache_value', 'updated_at'];

    public function __construct(private readonly FeedReader $reader, private readonly RegionKeyResolver $regions = new RegionKeyResolver())
    {
    }

    /**
     * @return array{page:array,regions:list<array{region:int,key:string,blocks:list<array>}>}|null
     */
    public function build(string $app, string $slug): ?array
    {
        $page = $this->reader->page($app, $slug);
        if ($page === null) {
            return null;
        }
        $page['slug'] = $slug;
        $byRegion = [];
        foreach ($this->reader->pageBlocks((int)$page['id']) as $row) {
            $block = $this->reader->block((int)$row['block_id']);
            $block !== null && $byRegion[(int)$row['region']][] = $this->blockOf($block);
        }
        ksort($byRegion);
        $layout = (string)$page['layout'];
        $regions = [];
        foreach ($byRegion as $region => $blocks) {
            $regions[] = ['region' => $region, 'key' => $this->regions->resolve($layout, $region), 'blocks' => $blocks];
        }
        return ['page' => array_intersect_key($page, array_flip(self::PAGE_FIELDS)), 'regions' => $regions];
    }

    private function blockOf(array $block): array
    {
        return ['id' => (int)$block['id'], 'type' => (string)$block['type'], 'name' => (string)$block['name'], 'params' => BlockParamsCodec::decode($block['params'] ?? '')];
    }
}
