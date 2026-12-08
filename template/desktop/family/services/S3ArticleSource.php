<?php

declare(strict_types=1);

namespace template\desktop\family\services;

use common\components\feed\S3Store;
use common\components\feed\sinks\S3Sink;
use common\models\Article;
use common\models\Term;

/**
 * Reads the S3 read model written by S3Sink. Lists are ordered key listings (newest first).
 *
 * # 12062026 "Most viewed" is not supported by S3 (no secondary ordering): it returns the newest articles.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class S3ArticleSource implements ArticleSource
{
    use HydratesRows;

    public function __construct(private readonly S3Store $store, private readonly ?int $now = null)
    {
    }

    public function isBuilt(): bool
    {
        return $this->store->getJson('built') !== null;
    }

    public function term(int $id): ?Term
    {
        return $this->hydrateTerm($this->store->getJson("term/$id"));
    }

    public function termBySlug(string $slug): ?Term
    {
        return $this->hydrateTerm($this->store->getJson(S3Sink::scopedSlug(ArticleFeed::TAXONOMY_ID, $slug)));
    }

    public function list(int $termId, int $limit, int $offset, string $order): array
    {
        $keys = array_slice($this->store->list($this->prefix($termId), $offset + $limit, $this->startAfter($termId)), $offset, $limit);
        $items = [];
        foreach ($keys as $key) {
            $id = S3Sink::MAX - (int)substr($key, -10);
            $card = $this->store->getJson("card/$id");
            if ($card) {
                $items[] = $this->hydrateArticle($card);
            }
        }
        return $items;
    }

    # 12072026 Priority lists are only built for the db and redis providers; the hero then falls back to the newest story.
    public function prioritized(int $termId, int $limit): array
    {
        return [];
    }

    # 12082026 Arrangements are not mirrored to this backend yet: its blocks stay automatic.
    public function arranged(int $pageId, int $blockId): ?array
    {
        return null;
    }

    public function count(int $termId): int
    {
        return $this->store->count($this->prefix($termId), $this->startAfter($termId));
    }

    public function bySlug(string $slug): ?Article
    {
        $ref = $this->store->getJson("slug/$slug");
        $row = $ref ? $this->store->getJson('art/' . (int)$ref['id']) : null;
        return $row && (int)$row['published_at'] < ($this->now ?? time()) ? $this->hydrateArticle($row) : null;
    }

    public function primaryTermId(int $articleId): int
    {
        return (int)($this->store->getJson("card/$articleId")['_primary'] ?? 0);
    }

    private function prefix(int $termId): string
    {
        return $termId > 0 ? "idx/l/t-$termId/" : 'idx/l/x-' . ArticleFeed::TAXONOMY_ID . '/';
    }

    # 12062026 Keys sort by (MAX - published_at): entries published before "now" start right after this marker.
    # 12062026 The marker must carry the list prefix too, otherwise it sorts before every key and hides nothing.
    private function startAfter(int $termId): string
    {
        return $this->prefix($termId) . sprintf('%010d-%010d', S3Sink::MAX - ($this->now ?? time()), S3Sink::MAX);
    }
}
