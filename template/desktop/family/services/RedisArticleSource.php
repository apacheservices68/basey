<?php

declare(strict_types=1);

namespace template\desktop\family\services;

use common\components\feed\FeedStore;
use common\models\Article;
use common\models\Term;

/**
 * Reads the Redis read model built by FeedJob. Hydrates Article/Term objects without touching MySQL.
 *
 * # 12062026 Lists are sorted sets of article ids (score = published_at or views), cards are JSON strings.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class RedisArticleSource implements ArticleSource
{
    use HydratesRows;

    public function __construct(private readonly FeedStore $store, private readonly ?ArticleSource $fallback = null, private readonly ?int $now = null)
    {
    }

    public function term(int $id): ?Term
    {
        return $this->hydrateTerm($this->store->getJson("term:$id")) ?? $this->fallbackIfEmpty()?->term($id);
    }

    public function termBySlug(string $slug): ?Term
    {
        return $this->hydrateTerm($this->store->getJson("termslug:$slug")) ?? $this->fallbackIfEmpty()?->termBySlug($slug);
    }

    public function list(int $termId, int $limit, int $offset, string $order): array
    {
        $key = $this->listKey($termId, $order);
        $now = $this->now ?? time();
        $ids = $order === ArticleFeed::ORDER_VIEWS
            ? $this->store->rangeTop($key, $offset, $limit)
            : $this->store->rangeNewest($key, $offset, $limit, $now);
        if (!$ids) {
            return $this->fallbackIfEmpty()?->list($termId, $limit, $offset, $order) ?? [];
        }
        $cards = $this->store->mgetJson(array_map(static fn ($id) => "card:$id", $ids));
        $items = [];
        foreach ($cards as $card) {
            # 12062026 Views order can hold a future-dated article, hide it like the SQL scope does.
            if ($card && (int)$card['published_at'] < $now) {
                $items[] = $this->hydrateArticle($card);
            }
        }
        return $items;
    }

    public function count(int $termId): int
    {
        $n = $this->store->countBefore($termId > 0 ? "l:t:$termId" : 'l:x:' . ArticleFeed::TAXONOMY_ID, $this->now ?? time());
        return $n === 0 ? ($this->fallbackIfEmpty()?->count($termId) ?? 0) : $n;
    }

    public function bySlug(string $slug): ?Article
    {
        $id = $this->store->hget('artslug', $slug);
        $row = $id !== null ? $this->store->getJson("art:$id") : null;
        if ($row && (int)$row['published_at'] < ($this->now ?? time())) {
            return $this->hydrateArticle($row);
        }
        return $row === null ? $this->fallbackIfEmpty()?->bySlug($slug) : null;
    }

    public function primaryTermId(int $articleId): int
    {
        $row = $this->store->getJson("card:$articleId");
        return $row !== null ? (int)($row['_primary'] ?? 0) : ($this->fallbackIfEmpty()?->primaryTermId($articleId) ?? 0);
    }

    # 12062026 MySQL is only consulted while the feed has never been built (marker: the `apps` entry), never for a plain not-found.
    private function fallbackIfEmpty(): ?ArticleSource
    {
        return $this->fallback !== null && $this->store->getString('apps') === null ? $this->fallback : null;
    }

    private function listKey(int $termId, string $order): string
    {
        $prefix = $order === ArticleFeed::ORDER_VIEWS ? 'v' : 'l';
        return $termId > 0 ? "$prefix:t:$termId" : "$prefix:x:" . ArticleFeed::TAXONOMY_ID;
    }
}
