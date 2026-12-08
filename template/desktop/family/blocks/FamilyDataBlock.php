<?php

declare(strict_types=1);

namespace template\desktop\family\blocks;

use common\models\Article;
use template\desktop\family\services\ArticleFeed;

/**
 * A block that lists articles. It always has TWO sources: the articles picked on "Xếp trang" and, while the block is
 * locked, its own automatic list. Both go through the same renderItems().
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
abstract class FamilyDataBlock extends FamilyBlock
{
    /**
     * Source used while the block is not arranged.
     *
     * @return array<int,Article[]> position => articles, same shape as the arranged source
     */
    abstract protected function automaticItems(ArticleFeed $feed): array;

    /**
     * @param array<int,Article[]> $items position => articles, from either source
     */
    abstract protected function renderItems(array $items): string;

    # 12082026 Hook: false hides the block (e.g. the term it points at does not exist).
    protected function prepare(ArticleFeed $feed): bool
    {
        return true;
    }

    final protected function renderBlock(): string
    {
        $feed = new ArticleFeed();
        return $this->prepare($feed) ? $this->renderItems($this->arranged($feed) ?? $this->automaticItems($feed)) : '';
    }
}
