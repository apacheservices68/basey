<?php

declare(strict_types=1);

namespace common\components\arrangement;

use common\components\feed\FeedIndexer;
use common\components\feed\FeedPublisher;
use common\models\Article;
use Yii;
use yii\db\Query;

/**
 * MySQL side of "Xếp trang". A block layout is `position => article ids in display order`.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class ArrangementRepository
{
    public const TABLE = '{{%page_arrangement}}';
    # 12082026 Marker row: the block is unlocked on this page.
    private const MARKER = 0;

    /**
     * @return array<int,array<int,int[]>> block id => position => article ids (unlocked blocks only)
     */
    public function ofPage(int $pageId): array
    {
        $blocks = [];
        foreach ($this->rows(['page_id' => $pageId]) as $row) {
            $blocks[(int)$row['block_id']] ??= [];
            if ((int)$row['position'] !== self::MARKER) {
                $blocks[(int)$row['block_id']][(int)$row['position']][] = (int)$row['article_id'];
            }
        }
        return $blocks;
    }

    /**
     * @return array<int,int[]>|null position => article ids, null when the block is locked (automatic content)
     */
    public function ofBlock(int $pageId, int $blockId): ?array
    {
        return $this->ofPage($pageId)[$blockId] ?? null;
    }

    /**
     * Replace the arrangement of a page. Blocks missing from $blocks become locked again and lose their articles.
     *
     * @param array<int,array<int,int[]>> $blocks block id => position => article ids
     * @param array<int,array<int,int>> $slots block id => position => capacity, for the arrangeable blocks of the page
     * @throws \InvalidArgumentException when the input does not fit the page
     */
    public function save(int $pageId, array $blocks, array $slots, ?int $userId = null): void
    {
        $blocks = $this->normalize($blocks, $slots);
        $old = $this->ofPage($pageId);
        Yii::$app->db->transaction(function () use ($pageId, $blocks, $old, $userId): void {
            Yii::$app->db->createCommand()->delete(self::TABLE, ['page_id' => $pageId])->execute();
            $this->insert($pageId, $blocks, $userId);
            foreach (array_keys($old + $blocks) as $blockId) {
                if (($old[$blockId] ?? null) !== ($blocks[$blockId] ?? null)) {
                    FeedPublisher::push(FeedIndexer::KIND_ARRANGEMENT, "$pageId-$blockId");
                }
            }
        });
    }

    private function normalize(array $blocks, array $slots): array
    {
        $clean = [];
        foreach ($blocks as $blockId => $positions) {
            if (!isset($slots[$blockId]) || !is_array($positions)) {
                throw new \InvalidArgumentException("Block $blockId không xếp được trên trang này.");
            }
            $clean[(int)$blockId] = $this->normalizeBlock((int)$blockId, $positions, $slots[$blockId]);
        }
        $this->assertPublished($clean);
        return $clean;
    }

    private function normalizeBlock(int $blockId, array $positions, array $capacity): array
    {
        ksort($positions);
        $clean = [];
        $seen = [];
        foreach ($positions as $position => $ids) {
            $ids = array_values(array_map('intval', (array)$ids));
            if (count($ids) > ($capacity[$position] ?? 0)) {
                throw new \InvalidArgumentException("Block $blockId: vị trí $position chứa quá số bài cho phép.");
            }
            foreach ($ids as $id) {
                if (isset($seen[$id])) {
                    throw new \InvalidArgumentException("Block $blockId: bài $id bị lặp.");
                }
                $seen[$id] = true;
            }
            if ($ids) {
                $clean[(int)$position] = $ids;
            }
        }
        return $clean;
    }

    private function assertPublished(array $blocks): void
    {
        $ids = [];
        foreach ($blocks as $positions) {
            $ids = array_merge($ids, ...array_values($positions));
        }
        $ids = array_unique($ids);
        $found = (int)Article::find()->where(['id' => $ids, 'status' => Article::STATUS_PUBLISHED])->count();
        if ($ids && $found !== count($ids)) {
            throw new \InvalidArgumentException('Có bài không tồn tại hoặc chưa xuất bản.');
        }
    }

    private function insert(int $pageId, array $blocks, ?int $userId): void
    {
        $rows = [];
        $now = time();
        foreach ($blocks as $blockId => $positions) {
            $rows[] = [$pageId, $blockId, self::MARKER, 0, 0, $userId, $now];
            foreach ($positions as $position => $ids) {
                foreach ($ids as $order => $id) {
                    $rows[] = [$pageId, $blockId, $position, $order + 1, $id, $userId, $now];
                }
            }
        }
        if ($rows) {
            Yii::$app->db->createCommand()->batchInsert(self::TABLE, ['page_id', 'block_id', 'position', 'sort_order', 'article_id', 'created_by', 'created_at'], $rows)->execute();
        }
    }

    private function rows(array $where): array
    {
        return (new Query())->from(self::TABLE)->where($where)->orderBy(['block_id' => SORT_ASC, 'position' => SORT_ASC, 'sort_order' => SORT_ASC])->all();
    }
}
