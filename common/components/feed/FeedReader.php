<?php

declare(strict_types=1);

namespace common\components\feed;

/**
 * Read side of the Redis read model, not tied to one site or taxonomy. The API reads through it, so the key layout
 * (see FeedIndexer) is known in one PHP place and no other reader has to copy it.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class FeedReader
{
    public const ORDER_LATEST = 'latest';
    public const ORDER_VIEWS = 'views';

    public function __construct(private readonly FeedStore $store, private readonly ?int $now = null)
    {
    }

    public static function app(): self
    {
        return new self(FeedStore::app());
    }

    public function page(string $app, string $slug): ?array
    {
        return $this->store->getJson(FeedKey::pageSlug("$app-$slug"));
    }

    /**
     * @return list<array{region:int,block_id:int}>
     */
    public function pageBlocks(int $pageId): array
    {
        return $this->store->getJson(FeedKey::pageBlocks($pageId))['rows'] ?? [];
    }

    public function block(int $id): ?array
    {
        return $this->store->getJson(FeedKey::block($id));
    }

    /**
     * @return list<array>|null menu items, null when the menu does not exist
     */
    public function menu(string $key): ?array
    {
        return $this->store->getJson(FeedKey::menu($key))['items'] ?? null;
    }

    public function term(int $id): ?array
    {
        return $this->store->getJson(FeedKey::term($id));
    }

    public function termBySlug(int $taxonomyId, string $slug): ?array
    {
        return $this->store->getJson(FeedKey::termSlug($taxonomyId, $slug));
    }

    public function tagBySlug(string $slug): ?array
    {
        return $this->store->getJson(FeedKey::tagSlug($slug));
    }

    /**
     * @return array{total:int,items:list<array>} cards of a tag, newest first, published before now
     */
    public function taggedArticles(int $tagId, int $limit, int $offset): array
    {
        $now = $this->now ?? time();
        $key = FeedKey::latest(FeedKey::tagScope($tagId));
        return ['total' => $this->store->countBefore($key, $now), 'items' => $this->cards($this->store->rangeNewest($key, $offset, $limit, $now), $now)];
    }

    /**
     * @return array{total:int,items:list<array>} cards of the term (or of the whole taxonomy when $termId is 0), published before now
     */
    public function articles(int $termId, int $limit, int $offset, string $order = self::ORDER_LATEST, int $taxonomyId = 0): array
    {
        $now = $this->now ?? time();
        $views = $order === self::ORDER_VIEWS;
        $scope = FeedKey::scope($termId, $taxonomyId);
        $ids = $views ? $this->store->mostViewedIds($scope, $offset, $limit) : $this->store->rangeNewest(FeedKey::latest($scope), $offset, $limit, $now);
        return ['total' => $this->store->countBefore(FeedKey::latest($scope), $now), 'items' => $this->cards($ids, $now)];
    }

    /**
     * Priority list first (priority 1 leads, newest first inside a level), padded with the latest cards, no duplicates.
     * Mirrors FamilyHero::highlighted of the PHP frontend.
     *
     * @return list<array>
     */
    public function highlighted(int $termId, int $limit, int $taxonomyId = 0): array
    {
        $now = $this->now ?? time();
        $scope = FeedKey::scope($termId, $taxonomyId);
        $items = $this->prioritized($termId, $limit, $taxonomyId);
        if (count($items) < $limit) {
            $seen = array_map(static fn (array $c): int => (int)$c['id'], $items);
            $fill = $this->cards($this->store->rangeNewest(FeedKey::latest($scope), 0, $limit + count($seen), $now), $now);
            $fill = array_filter($fill, static fn (array $c): bool => !in_array((int)$c['id'], $seen, true));
            $items = array_merge($items, array_slice(array_values($fill), 0, $limit - count($items)));
        }
        return $items;
    }

    /**
     * @return list<array> cards of the priority lists only (priority 1 leads), never padded
     */
    public function prioritized(int $termId, int $limit, int $taxonomyId = 0): array
    {
        $now = $this->now ?? time();
        return $this->cards($this->store->prioritizedIds(FeedKey::scope($termId, $taxonomyId), $limit, $now), $now);
    }

    public function count(int $termId, int $taxonomyId = 0): int
    {
        return $this->store->countBefore(FeedKey::latest(FeedKey::scope($termId, $taxonomyId)), $this->now ?? time());
    }

    public function primaryTermId(int $articleId): int
    {
        return (int)($this->store->getJson(FeedKey::card($articleId))['_primary'] ?? 0);
    }

    /**
     * @return array<int,list<array>>|null position => cards in the picked order, null = the block is not arranged
     */
    public function arrangement(int $pageId, int $blockId): ?array
    {
        $marker = $this->store->getJson(FeedKey::arrangement($pageId, $blockId));
        if ($marker === null) {
            return null;
        }
        $now = $this->now ?? time();
        $result = [];
        foreach ($marker['positions'] as $position) {
            $result[(int)$position] = $this->cards($this->store->rangeAll(FeedKey::arrangement($pageId, $blockId, (int)$position)), $now);
        }
        return $result;
    }

    /**
     * @param string[] $ids
     * @return list<array>
     */
    private function cards(array $ids, int $now): array
    {
        $cards = $ids ? $this->store->mgetJson(array_map(FeedKey::card(...), $ids)) : [];
        return array_values(array_filter($cards, static fn (?array $c): bool => $c !== null && (int)$c['published_at'] < $now));
    }

    public function article(string $slug): ?array
    {
        $id = $this->store->hget(FeedKey::ARTICLE_SLUGS, $slug);
        $row = $id !== null ? $this->store->getJson(FeedKey::article($id)) : null;
        return $row && (int)$row['published_at'] < ($this->now ?? time()) ? $row : null;
    }
}
