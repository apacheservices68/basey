<?php

declare(strict_types=1);

namespace common\components\feed\sinks;

use common\components\feed\FeedConnections;

/**
 * Builds the extra sinks listed in FEED_SINKS (comma separated: s3, elasticsearch). Redis is always written.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class FeedSinks
{
    /**
     * @return FeedSink[]
     */
    public static function fromEnv(): array
    {
        $sinks = [];
        foreach (array_filter(array_map('trim', explode(',', (string)env('FEED_SINKS', 'redis')))) as $name) {
            $sinks[] = match ($name) {
                's3' => new S3Sink(FeedConnections::s3()),
                'elasticsearch' => new ElasticSink(FeedConnections::elastic()),
                'redis' => null,
                default => throw new \InvalidArgumentException("Unknown FEED_SINKS entry: $name"),
            };
        }
        return array_values(array_filter($sinks));
    }
}
