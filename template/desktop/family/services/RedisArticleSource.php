<?php

declare(strict_types=1);

namespace template\desktop\family\services;

use common\components\feed\FeedKey;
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

    public function __construct(private readonly FeedStore $store, private readonly ?int $now = null)
    {
    }

    public function term(int $id): ?Term
    {
        return $this->hydrateTerm($this->store->getJson(FeedKey::term($id)));
    }

    public function termBySlug(string $slug): ?Term
    {
        # 12072026 Same slug may exist in other taxonomies; this site only reads its own.
        return $this->hydrateTerm($this->store->getJson(FeedKey::termSlug(ArticleFeed::TAXONOMY_ID, $slug)));
    }

    public function list(int $termId, int $limit, int $offset, string $order): array
    {
        $key = $this->listKey($termId, $order);
        $now = $this->now ?? time();
        $ids = $order === ArticleFeed::ORDER_VIEWS
            ? $this->store->rangeTop($key, $offset, $limit)
            : $this->store->rangeNewest($key, $offset, $limit, $now);
        if (!$ids) {
            return [];
        }
        $cards = $this->store->mgetJson(array_map(FeedKey::card(...), $ids));
        $items = [];
        foreach ($cards as $card) {
            # 12062026 Views order can hold a future-dated article, hide it like the SQL scope does.
            if ($card && (int)$card['published_at'] < $now) {
                $items[] = $this->hydrateArticle($card);
            }
        }
        return $items;
    }

    public function prioritized(int $termId, int $limit): array
    {
        $now = $this->now ?? time();
        $ids = $this->store->rangeNewest(FeedKey::prioritized(FeedKey::scope($termId, ArticleFeed::TAXONOMY_ID)), 0, 60, $now);
        $cards = $ids ? array_filter($this->store->mgetJson(array_map(FeedKey::card(...), $ids))) : [];
        # 12072026 Stable sort keeps newest-first inside the same priority (the zset already returns newest first).
        usort($cards, static fn (array $a, array $b) => (int)$a['_priority'] <=> (int)$b['_priority']);
        return array_map(fn (array $c) => $this->hydrateArticle($c), array_slice($cards, 0, $limit));
    }

    public function arranged(int $pageId, int $blockId): ?array
    {
        $marker = $this->store->getJson(FeedKey::arrangement($pageId, $blockId));
        if ($marker === null) {
            return null;
        }
        $now = $this->now ?? time();
        $result = [];
        foreach ($marker['positions'] as $position) {
            $ids = $this->store->rangeAll(FeedKey::arrangement($pageId, $blockId, (int)$position));
            $cards = $ids ? array_filter($this->store->mgetJson(array_map(FeedKey::card(...), $ids))) : [];
            $cards = array_filter($cards, static fn (array $c) => (int)$c['published_at'] < $now);
            $result[(int)$position] = array_map(fn (array $c) => $this->hydrateArticle($c), array_values($cards));
        }
        return $result;
    }

    public function count(int $termId): int
    {
        return $this->store->countBefore(FeedKey::latest(FeedKey::scope($termId, ArticleFeed::TAXONOMY_ID)), $this->now ?? time());
    }

    public function bySlug(string $slug): ?Article
    {
        $id = $this->store->hget(FeedKey::ARTICLE_SLUGS, $slug);
        $row = $id !== null ? $this->store->getJson(FeedKey::article($id)) : null;
        return $row && (int)$row['published_at'] < ($this->now ?? time()) ? $this->hydrateArticle($row) : null;
    }

    public function primaryTermId(int $articleId): int
    {
        $row = $this->store->getJson(FeedKey::card($articleId));
        return (int)($row['_primary'] ?? 0);
    }


    private function listKey(int $termId, string $order): string
    {
        $scope = FeedKey::scope($termId, ArticleFeed::TAXONOMY_ID);
        return $order === ArticleFeed::ORDER_VIEWS ? FeedKey::mostViewed($scope) : FeedKey::latest($scope);
    }
}
