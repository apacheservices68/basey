<?php

declare(strict_types=1);

namespace template\desktop\family\services;

use common\models\Article;
use common\models\Term;

/**
 * Wraps a feed source: while the feed has never been built, or when its backend is down, MySQL answers instead.
 * Once the feed is built a plain "not found" stays a not-found (MySQL is not asked again).
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class FailoverArticleSource implements ArticleSource
{
    private ?bool $built = null;

    /**
     * @param callable():bool $isBuilt
     */
    public function __construct(private readonly ArticleSource $primary, private readonly ArticleSource $fallback, private $isBuilt)
    {
    }

    public function term(int $id): ?Term
    {
        return $this->run(fn (ArticleSource $s) => $s->term($id));
    }

    public function termBySlug(string $slug): ?Term
    {
        return $this->run(fn (ArticleSource $s) => $s->termBySlug($slug));
    }

    public function list(int $termId, int $limit, int $offset, string $order): array
    {
        return $this->run(fn (ArticleSource $s) => $s->list($termId, $limit, $offset, $order));
    }

    public function count(int $termId): int
    {
        return $this->run(fn (ArticleSource $s) => $s->count($termId));
    }

    public function bySlug(string $slug): ?Article
    {
        return $this->run(fn (ArticleSource $s) => $s->bySlug($slug));
    }

    public function primaryTermId(int $articleId): int
    {
        return $this->run(fn (ArticleSource $s) => $s->primaryTermId($articleId));
    }

    private function run(callable $call): mixed
    {
        try {
            $this->built ??= (bool)($this->isBuilt)();
            if ($this->built) {
                return $call($this->primary);
            }
            \Yii::warning('Feed not built yet, reading MySQL', __METHOD__);
        } catch (\Throwable $e) {
            \Yii::error('Feed backend failed, reading MySQL: ' . $e->getMessage(), __METHOD__);
        }
        return $call($this->fallback);
    }
}
