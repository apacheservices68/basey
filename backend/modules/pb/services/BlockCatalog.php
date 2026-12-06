<?php

declare(strict_types=1);

namespace backend\modules\pb\services;

use backend\modules\pb\models\pb\Block;
use backend\modules\pb\models\pb\DynamicPageBlock;
use lib\single\ZyzHelpers;
use yii\db\ActiveQuery;

/**
 * Block library queries: search, type labels and how many placements use each block.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class BlockCatalog
{
    public function query(?string $keyword = null, ?string $type = null): ActiveQuery
    {
        $usage = DynamicPageBlock::find()->select('COUNT(*)')->where('{{%dynamic_page_block}}.block_id = {{%block}}.id');
        $query = Block::find()->select(['{{%block}}.*', 'usage' => $usage]);
        $query->andFilterWhere(['like', '{{%block}}.name', $keyword])->andFilterWhere(['{{%block}}.type' => $type]);
        return $query;
    }

    # 12062026 type id => human name; unknown types fall back to their id.
    public function typeLabels(): array
    {
        return (array)ZyzHelpers::getAvailableBlocks(true);
    }

    public function typeLabel(string $type): string
    {
        return $this->typeLabels()[$type] ?? $type;
    }

    # 12062026 Light list for the page builder library panel.
    public function libraryItems(): array
    {
        $labels = $this->typeLabels();
        $items = [];
        foreach ($this->query()->orderBy(['{{%block}}.name' => SORT_ASC])->all() as $block) {
            $items[] = [
                'id' => (int)$block->id,
                'name' => $block->name,
                'type' => $block->type,
                'typeLabel' => $labels[$block->type] ?? $block->type,
                'usage' => (int)$block->usage,
            ];
        }
        return $items;
    }
}
