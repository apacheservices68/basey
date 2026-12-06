<?php

declare(strict_types=1);

namespace backend\modules\pb\services;

use backend\modules\pb\models\pb\Block;
use backend\modules\pb\models\pb\Constant;
use backend\modules\pb\models\pb\DynamicPage;
use backend\modules\pb\models\pb\DynamicPageBlock;
use InvalidArgumentException;
use Yii;

/**
 * Saves a page together with the blocks placed in its regions, in one transaction.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class PagePlacementService
{
    public function save(DynamicPage $page, array $placements): bool
    {
        $placements = $this->normalize($placements);
        $transaction = DynamicPage::getDb()->beginTransaction();
        try {
            $previous = $page->isNewRecord ? [] : $this->regionsOf((int)$page->id);
            if (!$page->save()) {
                $transaction->rollBack();
                return false;
            }
            $this->replace($page, $placements);
            $transaction->commit();
        } catch (\Throwable $e) {
            $transaction->rollBack();
            throw $e;
        }
        $this->invalidate((int)$page->id, array_unique(array_merge($previous, array_column($placements, 'region'))));
        return true;
    }

    # 12062026 Placements travel as a JSON list; shape and block ids are checked before touching the DB.
    public function parse(?string $json): array
    {
        if ($json === null || trim($json) === '') {
            return [];
        }
        $list = json_decode($json, true);
        if (!is_array($list)) {
            throw new InvalidArgumentException('Placements must be a JSON list.');
        }
        return $list;
    }

    private function normalize(array $placements): array
    {
        $clean = [];
        foreach ($placements as $item) {
            $clean[] = [
                'region' => (int)($item['region'] ?? 0),
                'block_id' => (int)($item['block_id'] ?? 0),
                'status' => (int)($item['status'] ?? Constant::PAGE_BLOCK_ACTIVE) === Constant::PAGE_BLOCK_DISABLE
                    ? Constant::PAGE_BLOCK_DISABLE : Constant::PAGE_BLOCK_ACTIVE,
            ];
        }
        $this->assertBlocksExist(array_column($clean, 'block_id'));
        return $clean;
    }

    private function assertBlocksExist(array $ids): void
    {
        $ids = array_values(array_unique($ids));
        if ($ids !== [] && Block::find()->where(['id' => $ids])->count() !== count($ids)) {
            throw new InvalidArgumentException('A placed block does not exist.');
        }
    }

    private function replace(DynamicPage $page, array $placements): void
    {
        DynamicPageBlock::deleteAll(['page_id' => $page->id]);
        $order = [];
        foreach ($placements as $item) {
            $order[$item['region']] = ($order[$item['region']] ?? 0) + 1;
            $row = new DynamicPageBlock([
                'page_id' => $page->id,
                'block_id' => $item['block_id'],
                'region' => $item['region'],
                'block_order' => $order[$item['region']],
                'status' => $item['status'],
            ]);
            $row->save(false);
        }
    }

    private function regionsOf(int $pageId): array
    {
        return array_map('intval', DynamicPageBlock::find()->select('region')->distinct()->where(['page_id' => $pageId])->column());
    }

    # 12062026 deleteAll() skips model events, so the frontend cache keys are cleared by hand (all-regions key is -1).
    private function invalidate(int $pageId, array $regions): void
    {
        $cache = Yii::$app->cache;
        foreach (array_merge($regions, [-1]) as $region) {
            $cache->delete([DynamicPageBlock::class, $pageId, $region]);
            $cache->delete([DynamicPageBlock::class, (string)$pageId, (string)$region]);
        }
    }
}
