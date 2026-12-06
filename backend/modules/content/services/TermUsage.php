<?php

declare(strict_types=1);

namespace backend\modules\content\services;

use backend\modules\pb\models\pb\Block;
use backend\modules\pb\models\pb\DynamicPage;
use backend\modules\pb\models\pb\DynamicPageBlock;
use common\components\pageblock\BlockParamsCodec;
use common\models\Term;

/**
 * Where a term is used by the page builder: blocks that reference it and pages named after it.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class TermUsage
{
    # 12062026 Block params keep the term id as a plain value under these keys (e.g. featured items[].term).
    private const TERM_KEYS = ['term', 'term_id'];

    /**
     * @return list<array{block: Block, pages: list<DynamicPage>}>
     */
    public function blocks(Term $term): array
    {
        $blocks = array_filter($this->candidates(), fn(Block $b): bool => $this->refers(BlockParamsCodec::decode($b->params), (string)$term->id));
        $pages = $this->pagesByBlock(array_map(static fn(Block $b): int => (int)$b->id, $blocks));
        return array_map(static fn(Block $b): array => ['block' => $b, 'pages' => $pages[$b->id] ?? []], array_values($blocks));
    }

    # 12062026 Yii1 convention: a category page has the slug "<app>-<term slug>" (see ZyzHelpers::getListForSort).
    /**
     * @return list<DynamicPage>
     */
    public function pagesBySlug(Term $term): array
    {
        $slugs = [];
        foreach (array_unique(array_values((array)getDomains())) as $app) {
            $slugs[] = $app . '-' . $term->slug;
        }
        return $slugs === [] ? [] : DynamicPage::find()->where(['slug' => $slugs])->all();
    }

    # 12062026 Cheap SQL pre-filter; the exact check happens on the decoded params.
    private function candidates(): array
    {
        $query = Block::find()->orderBy('name');
        $query->where(['or', ...array_map(static fn(string $k): array => ['like', 'params', '"' . $k . '"'], self::TERM_KEYS)]);
        return $query->all();
    }

    private function refers(array $data, string $id): bool
    {
        foreach ($data as $key => $value) {
            if (is_array($value) ? $this->refers($value, $id) : (in_array($key, self::TERM_KEYS, true) && (string)$value === $id)) {
                return true;
            }
        }
        return false;
    }

    private function pagesByBlock(array $blockIds): array
    {
        if ($blockIds === []) {
            return [];
        }
        $map = [];
        foreach (DynamicPageBlock::find()->with('page')->where(['block_id' => $blockIds])->all() as $row) {
            if ($row->page) {
                $map[$row->block_id][$row->page->id] = $row->page;
            }
        }
        return array_map('array_values', $map);
    }
}
