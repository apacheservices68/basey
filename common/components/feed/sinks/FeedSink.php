<?php

declare(strict_types=1);

namespace common\components\feed\sinks;

/**
 * An extra read-model backend written by FeedIndexer next to Redis (S3, Elasticsearch...).
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
interface FeedSink
{
    public function name(): string;

    /**
     * @param array $row  all article attributes plus `_terms` (term_id/taxonomy_id/data) and `_primary`
     * @param array $card list columns plus `_primary`
     */
    public function putArticle(int $id, array $row, array $card): void;

    public function removeArticle(int $id): void;

    public function putTerm(int $id, array $term): void;

    public function removeTerm(int $id): void;

    public function markBuilt(): void;

    public function flush(): void;
}
