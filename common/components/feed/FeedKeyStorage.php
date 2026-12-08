<?php

declare(strict_types=1);

namespace common\components\feed;

use common\components\keyStorage\KeyStorage;

/**
 * Key-Value Storage for a page served 100% from the feed: reads `ks:<key>` from Redis, never MySQL.
 *
 * # 12062026 Backend edits still land in MySQL and FeedSyncBehavior mirrors them into Redis through RabbitMQ.
 * # 12062026 A key missing from Redis is "not set" (default). A Redis outage is not swallowed: the error handler answers 404.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class FeedKeyStorage extends KeyStorage
{
    public function get($key, $default = null, $cache = true, $cachingDuration = false)
    {
        $row = FeedStore::app()->getJson(FeedKey::keyStorage($key));
        return $row === null ? $default : $row['value'];
    }
}
