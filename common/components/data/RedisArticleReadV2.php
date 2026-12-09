<?php

declare(strict_types=1);

namespace common\components\data;

use common\components\feed\FeedReader;

/**
 * V2 article reads of RedisCacheLayer. The key layout stays inside FeedReader, which the API reads through as well.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
trait RedisArticleReadV2
{
    public function getListByTermV2(int $taxonomyId, int $termId, int $limit, int $offset = 0, string $order = DataProvider::ORDER_LATEST): array
    {
        return $this->reader()->articles($termId, $limit, $offset, $order, $taxonomyId)['items'];
    }

    public function getListByPriorV2(int $taxonomyId, int $termId, int $limit): array
    {
        return $this->reader()->prioritized($termId, $limit, $taxonomyId);
    }

    public function countByTermV2(int $taxonomyId, int $termId): int
    {
        return $this->reader()->count($termId, $taxonomyId);
    }

    public function getTermByIdV2(int $taxonomyId, int $id): ?array
    {
        $term = $this->reader()->term($id);
        return $term !== null && (int)($term['taxonomy_id'] ?? 0) === $taxonomyId ? $term : null;
    }

    public function getObjectDetailBySlugV2(string $slug): ?array
    {
        return $this->reader()->article($slug);
    }

    public function getPrimaryTermIdV2(int $articleId): int
    {
        return $this->reader()->primaryTermId($articleId);
    }

    public function getArrangementV2(int $pageId, int $blockId): ?array
    {
        return $this->reader()->arrangement($pageId, $blockId);
    }

    public function getMenuItemsV2(string $key): ?array
    {
        return $this->reader()->menu($key);
    }

    private function reader(): FeedReader
    {
        return new FeedReader($this->store());
    }
}
