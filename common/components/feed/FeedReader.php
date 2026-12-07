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
     * @return array{total:int,items:list<array>} cards of the term, published before now
     */
    public function articles(int $termId, int $limit, int $offset, string $order = self::ORDER_LATEST): array
    {
        $now = $this->now ?? time();
        $views = $order === self::ORDER_VIEWS;
        $key = ($views ? 'v' : 'l') . ":t:$termId";
        $ids = $views ? $this->store->rangeTop($key, $offset, $limit) : $this->store->rangeNewest($key, $offset, $limit, $now);
        $cards = $ids ? $this->store->mgetJson(array_map(static fn (string $id): string => "card:$id", $ids)) : [];
        $items = array_values(array_filter($cards, static fn (?array $c): bool => $c !== null && (int)$c['published_at'] < $now));
        return ['total' => $this->store->countBefore("l:t:$termId", $now), 'items' => $items];
    }

    public function article(string $slug): ?array
    {
        $id = $this->store->hget('artslug', $slug);
        $row = $id !== null ? $this->store->getJson("art:$id") : null;
        return $row && (int)$row['published_at'] < ($this->now ?? time()) ? $row : null;
    }
}
