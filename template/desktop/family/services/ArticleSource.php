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

    public function count(int $termId): int;

    public function bySlug(string $slug): ?Article;

    public function primaryTermId(int $articleId): int;
}
