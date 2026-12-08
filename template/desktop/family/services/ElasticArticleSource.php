<?php

declare(strict_types=1);

namespace template\desktop\family\services;

use common\components\feed\ElasticStore;
use common\models\Article;
use common\models\Term;

/**
 * Reads articles and terms from Elasticsearch (indices written by ElasticSink).
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class ElasticArticleSource implements ArticleSource
{
    use HydratesRows;

    private const CARD_FIELDS = ['id', 'slug', 'title', 'excerpt', 'thumbnail_base_url', 'thumbnail_path', 'published_at', 'views', 'author_name', 'primary_term'];

    public function __construct(private readonly ElasticStore $store, private readonly ?int $now = null)
    {
    }

    public function isBuilt(): bool
    {
        return $this->store->get('terms', '__built__') !== null;
    }

    public function term(int $id): ?Term
    {
        return $this->hydrateTerm($this->store->get('terms', $id));
    }

    public function termBySlug(string $slug): ?Term
    {
        $hits = $this->store->search('terms', ['size' => 1, 'query' => ['bool' => ['filter' => [['term' => ['slug' => $slug]], ['term' => ['taxonomy_id' => ArticleFeed::TAXONOMY_ID]]]]]]);
        return $this->hydrateTerm($hits[0] ?? null);
    }

    public function list(int $termId, int $limit, int $offset, string $order): array
    {
        $sort = $order === ArticleFeed::ORDER_VIEWS
            ? [['views' => 'desc'], ['id' => 'desc']]
            : [['published_at' => 'desc'], ['id' => 'desc']];
        $hits = $this->store->search('articles', ['from' => $offset, 'size' => $limit, 'sort' => $sort, '_source' => self::CARD_FIELDS, 'query' => $this->query($termId)]);
        return array_map(fn (array $h) => $this->hydrateArticle($this->hydrateArticleRow($h)), $hits);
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
        return $this->store->count('articles', $this->query($termId));
    }

    public function bySlug(string $slug): ?Article
    {
        $hits = $this->store->search('articles', ['size' => 1, 'query' => ['bool' => ['filter' => [['term' => ['slug' => $slug]], $this->published()]]]]);
        return isset($hits[0]) ? $this->hydrateArticle($this->hydrateArticleRow($hits[0])) : null;
    }

    public function primaryTermId(int $articleId): int
    {
        return (int)($this->store->get('articles', $articleId)['primary_term'] ?? 0);
    }

    private function query(int $termId): array
    {
        $scope = $termId > 0 ? ['term' => ['terms' => $termId]] : ['term' => ['taxonomies' => ArticleFeed::TAXONOMY_ID]];
        return ['bool' => ['filter' => [$scope, $this->published()]]];
    }

    private function published(): array
    {
        return ['range' => ['published_at' => ['lt' => $this->now ?? time()]]];
    }

    # 12062026 Extra document fields (terms, taxonomies, primary_term) are not Article attributes.
    private function hydrateArticleRow(array $row): array
    {
        return array_diff_key($row, array_flip(['terms', 'taxonomies', 'primary_term']));
    }
}
