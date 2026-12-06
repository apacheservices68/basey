<?php

declare(strict_types=1);

namespace common\components\feed;

use Aws\S3\Exception\S3Exception;
use Aws\S3\S3Client;

/**
 * Minimal object store used by the S3 feed: JSON objects and ordered key listings.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class S3Store
{
    private bool $bucketReady = false;

    public function __construct(private readonly S3Client $s3, private readonly string $bucket, private readonly string $prefix)
    {
    }

    public function key(string $name): string
    {
        return $this->prefix . '/' . $name;
    }

    public function putJson(string $name, array $data): void
    {
        $this->ensureBucket();
        $this->s3->putObject(['Bucket' => $this->bucket, 'Key' => $this->key($name), 'Body' => json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 'ContentType' => 'application/json']);
    }

    public function getJson(string $name): ?array
    {
        try {
            $body = (string)$this->s3->getObject(['Bucket' => $this->bucket, 'Key' => $this->key($name)])['Body'];
        } catch (S3Exception $e) {
            if ($e->getStatusCode() === 404) {
                return null;
            }
            throw $e;
        }
        $data = json_decode($body, true);
        return is_array($data) ? $data : null;
    }

    /**
     * @param string[] $names
     */
    public function delete(array $names): void
    {
        foreach (array_chunk(array_values(array_unique($names)), 1000) as $chunk) {
            $this->s3->deleteObjects(['Bucket' => $this->bucket, 'Delete' => ['Objects' => array_map(fn ($n) => ['Key' => $this->key($n)], $chunk), 'Quiet' => true]]);
        }
    }

    /**
     * Keys (without the store prefix) under $prefix in lexicographic order.
     *
     * @return string[]
     */
    public function list(string $prefix, int $limit, ?string $startAfter = null): array
    {
        $out = [];
        $cut = strlen($this->key(''));
        $token = null;
        do {
            $args = ['Bucket' => $this->bucket, 'Prefix' => $this->key($prefix), 'MaxKeys' => min(1000, $limit - count($out))];
            if ($token) {
                $args['ContinuationToken'] = $token;
            } elseif ($startAfter !== null) {
                $args['StartAfter'] = $this->key($startAfter);
            }
            $res = $this->s3->listObjectsV2($args);
            foreach ($res['Contents'] ?? [] as $obj) {
                $out[] = substr((string)$obj['Key'], $cut);
            }
            $token = $res['IsTruncated'] ? $res['NextContinuationToken'] : null;
        } while ($token && count($out) < $limit);
        return $out;
    }

    public function count(string $prefix, ?string $startAfter = null): int
    {
        return count($this->list($prefix, PHP_INT_MAX, $startAfter));
    }

    public function flush(): void
    {
        # 12062026 Create the bucket first so flushing a fresh S3 (or the test bucket) does not fail.
        $this->ensureBucket();
        do {
            $keys = $this->list('', 1000);
            $this->delete($keys);
        } while ($keys);
    }

    private function ensureBucket(): void
    {
        if ($this->bucketReady) {
            return;
        }
        if (!$this->s3->doesBucketExistV2($this->bucket)) {
            $this->s3->createBucket(['Bucket' => $this->bucket]);
        }
        $this->bucketReady = true;
    }
}
