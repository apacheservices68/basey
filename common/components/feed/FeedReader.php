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
        return $this->store->getJson("pageslug:$app-$slug");
    }

    /**
     * @return list<array{region:int,block_id:int}>
     */
    public function pageBlocks(int $pageId): array
    {
        return $this->store->getJson("pageblocks:$pageId")['rows'] ?? [];
    }

    public function block(int $id): ?array
    {
        return $this->store->getJson("block:$id");
    }

    /**
     * @return list<array>|null menu items, null when the menu does not exist
     */
    public function menu(string $key): ?array
    {
        return $this->store->getJson("menu:$key")['items'] ?? null;
    }

    public function term(int $id): ?array
    {
        return $this->store->getJson("term:$id");
    }

    public function termBySlug(int $taxonomyId, string $slug): ?array
    {
        return $this->store->getJson(FeedIndexer::scopedSlugKey($taxonomyId, $slug));
    }

    /**
     * @return array{total:int,items:list<array>} cards of the term (or of the whole taxonomy when $termId is 0), published before now
     */
    public function articles(int $termId, int $limit, int $offset, string $order = self::ORDER_LATEST, int $taxonomyId = 0): array
    {
        $now = $this->now ?? time();
        $views = $order === self::ORDER_VIEWS;
        $scope = self::scope($termId, $taxonomyId);
        $key = ($views ? 'v' : 'l') . ":$scope";
        $ids = $views ? $this->store->rangeTop($key, $offset, $limit) : $this->store->rangeNewest($key, $offset, $limit, $now);
        return ['total' => $this->store->countBefore("l:$scope", $now), 'items' => $this->cards($ids, $now)];
    }

    /**
     * Priority list first (priority 1 leads, newest first inside a level), padded with the latest cards, no duplicates.
     * Mirrors ArticleFeed::highlighted of the PHP frontend.
     *
     * @return list<array>
     */
    public function highlighted(int $termId, int $limit, int $taxonomyId = 0): array
    {
        $now = $this->now ?? time();
        $scope = self::scope($termId, $taxonomyId);
        $items = $this->cards($this->store->rangeNewest("p:$scope", 0, 60, $now), $now);
        usort($items, static fn (array $a, array $b): int => (int)($a['_priority'] ?? 0) <=> (int)($b['_priority'] ?? 0));
        $items = array_slice($items, 0, $limit);
        if (count($items) < $limit) {
            $seen = array_map(static fn (array $c): int => (int)$c['id'], $items);
            $fill = $this->cards($this->store->rangeNewest("l:$scope", 0, $limit + count($seen), $now), $now);
            $fill = array_filter($fill, static fn (array $c): bool => !in_array((int)$c['id'], $seen, true));
            $items = array_merge($items, array_slice(array_values($fill), 0, $limit - count($items)));
        }
        return $items;
    }

    # 12072026 A term id wins; term 0 means "every article of the taxonomy" (the `x` lists).
    private static function scope(int $termId, int $taxonomyId): string
    {
        return $termId > 0 ? "t:$termId" : "x:$taxonomyId";
    }

    /**
     * @param string[] $ids
     * @return list<array>
     */
    private function cards(array $ids, int $now): array
    {
        $cards = $ids ? $this->store->mgetJson(array_map(static fn (string $id): string => "card:$id", $ids)) : [];
        return array_values(array_filter($cards, static fn (?array $c): bool => $c !== null && (int)$c['published_at'] < $now));
    }

    public function article(string $slug): ?array
    {
        $id = $this->store->hget('artslug', $slug);
        $row = $id !== null ? $this->store->getJson("art:$id") : null;
        return $row && (int)$row['published_at'] < ($this->now ?? time()) ? $row : null;
    }
}
