<?php

declare(strict_types=1);

namespace template\desktop\family\services;

use common\models\Article;
use common\models\Term;

/**
 * Where the afamily site reads articles and terms from (Redis read model or MySQL).
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
interface ArticleSource
{
    public function term(int $id): ?Term;

    public function termBySlug(string $slug): ?Term;

    /**
     * @return Article[]
     */
    public function list(int $termId, int $limit, int $offset, string $order): array;

    # 12072026 Articles with priority 1..3 (1 first, newest first inside a priority). May return [] when a backend cannot.
    /**
     * @return Article[]
     */
    public function prioritized(int $termId, int $limit): array;

    /**
     * Hand-picked articles of a block on a page, published ones only.
     *
     * @return array<int,Article[]>|null position => articles in order, null = not arranged
     */
    public function arranged(int $pageId, int $blockId): ?array;

    public function count(int $termId): int;

    public function bySlug(string $slug): ?Article;

    public function primaryTermId(int $articleId): int;
}
