<?php

declare(strict_types=1);

namespace common\components\feed;

use Aws\S3\S3Client;
use GuzzleHttp\Client;

/**
 * Builds the S3 and Elasticsearch clients of the feed from FEED_* environment variables.
 *
 * # 12062026 These are separate from AWS_* on purpose: the feed must never write to the production media bucket.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class FeedConnections
{
    public static function s3(): S3Store
    {
        $endpoint = (string)env('FEED_S3_ENDPOINT', 'http://s3:9090');
        $config = [
            'version' => 'latest',
            'region' => (string)env('FEED_S3_REGION', 'us-east-1'),
            'credentials' => ['key' => (string)env('FEED_S3_KEY', 'feed'), 'secret' => (string)env('FEED_S3_SECRET', 'feed')],
        ];
        # 12062026 Empty FEED_S3_ENDPOINT means real AWS S3; a value means a mock (path-style URLs).
        if ($endpoint !== '') {
            $config += ['endpoint' => $endpoint, 'use_path_style_endpoint' => true];
        }
        $client = new S3Client($config);
        return new S3Store($client, (string)env('FEED_S3_BUCKET', 'feed'), (string)(env('DATA_PREFIX') ?: 'zyz'));
    }

    public static function elastic(): ElasticStore
    {
        $http = new Client([
            'base_uri' => rtrim((string)env('FEED_ES_URL', 'http://elasticsearch:9200'), '/') . '/',
            'timeout' => 5,
            'connect_timeout' => 2,
            'http_errors' => false,
        ]);
        $prefix = (string)(env('FEED_ES_PREFIX') ?: env('DATA_PREFIX') ?: 'zyz');
        return new ElasticStore($http, $prefix, filter_var(env('FEED_ES_REFRESH', '1'), FILTER_VALIDATE_BOOLEAN));
    }
}
