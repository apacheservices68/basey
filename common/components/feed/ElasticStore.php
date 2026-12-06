<?php

declare(strict_types=1);

namespace common\components\feed;

use GuzzleHttp\Client;

/**
 * Minimal Elasticsearch client for the feed (REST over Guzzle): two indices, articles and terms.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class ElasticStore
{
    private array $ready = [];

    public function __construct(private readonly Client $http, private readonly string $prefix, private readonly bool $refresh = true)
    {
    }

    public function index(string $name): string
    {
        return strtolower($this->prefix . '_' . $name);
    }

    public function put(string $index, string|int $id, array $doc): void
    {
        $this->ensure($index);
        $this->call('PUT', $this->index($index) . '/_doc/' . rawurlencode((string)$id) . ($this->refresh ? '?refresh=true' : ''), $doc);
    }

    public function remove(string $index, string|int $id): void
    {
        $this->call('DELETE', $this->index($index) . '/_doc/' . rawurlencode((string)$id) . ($this->refresh ? '?refresh=true' : ''), null, [404]);
    }

    public function get(string $index, string|int $id): ?array
    {
        $res = $this->call('GET', $this->index($index) . '/_doc/' . rawurlencode((string)$id), null, [404]);
        return ($res['found'] ?? false) ? ($res['_source'] ?? null) : null;
    }

    /**
     * @return array<int,array> _source of each hit
     */
    public function search(string $index, array $body): array
    {
        $res = $this->call('POST', $this->index($index) . '/_search', $body, [404]);
        return array_map(static fn ($h) => $h['_source'] ?? [], $res['hits']['hits'] ?? []);
    }

    public function count(string $index, array $query): int
    {
        $res = $this->call('POST', $this->index($index) . '/_count', ['query' => $query], [404]);
        return (int)($res['count'] ?? 0);
    }

    public function drop(string $index): void
    {
        $this->call('DELETE', $this->index($index), null, [404]);
        unset($this->ready[$index]);
    }

    # 12062026 Explicit mapping: slug is a keyword (exact match), ids and times are numbers (sorting, ranges).
    private function ensure(string $index): void
    {
        if (isset($this->ready[$index])) {
            return;
        }
        $name = $this->index($index);
        if ($this->http->head($name)->getStatusCode() === 404) {
            $props = $index === 'articles'
                ? ['id' => ['type' => 'long'], 'slug' => ['type' => 'keyword'], 'title' => ['type' => 'text'], 'body' => ['type' => 'text'], 'published_at' => ['type' => 'long'], 'views' => ['type' => 'long'], 'terms' => ['type' => 'long'], 'taxonomies' => ['type' => 'long'], 'primary_term' => ['type' => 'long']]
                : ['slug' => ['type' => 'keyword'], 'taxonomy_id' => ['type' => 'long']];
            $this->call('PUT', $name, ['mappings' => ['properties' => $props]], [400]);
        }
        $this->ready[$index] = true;
    }

    /**
     * @param int[] $okStatuses extra statuses that are not errors (e.g. 404)
     */
    private function call(string $method, string $path, ?array $body = null, array $okStatuses = []): array
    {
        $res = $this->http->request($method, $path, $body !== null ? ['json' => $body] : []);
        $status = $res->getStatusCode();
        $data = json_decode((string)$res->getBody(), true) ?: [];
        if ($status >= 400 && !in_array($status, $okStatuses, true)) {
            throw new \RuntimeException("Elasticsearch $method $path failed ($status): " . substr((string)$res->getBody(), 0, 300));
        }
        return $data;
    }
}
