<?php

declare(strict_types=1);

namespace common\components\feed\sinks;

use common\components\feed\ElasticStore;

/**
 * Indexes articles and terms in Elasticsearch (indices {prefix}_articles and {prefix}_terms).
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class ElasticSink implements FeedSink
{
    public function __construct(private readonly ElasticStore $store)
    {
    }

    public function name(): string
    {
        return 'elasticsearch';
    }

    public function putArticle(int $id, array $row, array $card): void
    {
        $terms = $row['_terms'];
        unset($row['_terms'], $row['_primary']);
        $this->store->put('articles', $id, $row + [
            'terms' => array_values(array_unique(array_column($terms, 'term_id'))),
            'taxonomies' => array_values(array_unique(array_column($terms, 'taxonomy_id'))),
            'primary_term' => (int)$card['_primary'],
        ]);
    }

    public function removeArticle(int $id): void
    {
        $this->store->remove('articles', $id);
    }

    public function putTerm(int $id, array $term): void
    {
        $this->store->put('terms', $id, $term);
    }

    public function removeTerm(int $id): void
    {
        $this->store->remove('terms', $id);
    }

    public function markBuilt(): void
    {
        $this->store->put('terms', '__built__', ['built' => time()]);
    }

    public function flush(): void
    {
        $this->store->drop('articles');
        $this->store->drop('terms');
    }
}
