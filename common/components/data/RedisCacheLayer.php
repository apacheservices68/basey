<?php

declare(strict_types=1);

namespace common\components\data;

use common\components\feed\FeedStore;

/**
 * DATA_DRIVER=redis: pages, blocks, apps, terms and key-storage items are read from the Redis read model
 * that FeedJob builds from RabbitMQ. Everything else still inherits the MySQL implementation of DbLayer.
 *
 * # 12062026 Replaces the old RedisLayer (written for a schema that no longer exists). Nothing here writes.
 * # 12062026 No MySQL fallback: a missing key is empty data, even before the worker has built the feed.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class RedisCacheLayer extends DbLayer
{
    use RedisArticleReadV2;

    private ?FeedStore $feed = null;

    public function isConnected()
    {
        try {
            return (bool)$this->store()->cmd('PING');
        } catch (\Throwable) {
            return false;
        }
    }

    public function getPageDetail($param, $mode = 'id', $bc = true)
    {
        $key = ($mode == 'id' && is_numeric($param)) ? 'page:' . (int)$param : 'pageslug:' . (string)$param;
        $page = $this->read($key);
        if ($page === null) {
            return null;
        }
        if ($bc) {
            bc($page);
        }
        return $page;
    }

    public function getBlockDetail($id = 0): ?array
    {
        return $this->read('block:' . (int)$id);
    }

    /**
     * @return array region => block ids when $region is -1, otherwise the block details of that region
     */
    public function getPageBlocks($id, $region = -1)
    {
        $data = $this->read('pageblocks:' . (int)$id);
        if ($data === null) {
            return null;
        }
        $result = [];
        foreach ($data['rows'] as $row) {
            if ($region == -1) {
                $result[$row['region']][] = $row['block_id'];
            } elseif ((int)$row['region'] === (int)$region) {
                $result[] = $this->getBlockDetail($row['block_id']);
            }
        }
        return self::convertData($result);
    }

    public function getApps($type = 0)
    {
        $data = $this->read('apps');
        return $data['map'] ?? null;
    }

    public function getTermDetail($param, $mode = 'id')
    {
        $key = ($mode == 'id' && is_numeric($param)) ? 'termfull:' . (int)$param : 'termfullslug:' . (string)pStTs($param);
        return $this->read($key);
    }

    # 12082026 V1 finds a term by slug alone; V2 also takes the taxonomy, where the slug is unique.
    public function getTermDetailV2(int $taxonomyId, string $slug): ?array
    {
        return $this->read(\common\components\feed\FeedKey::termFullScopedSlug($taxonomyId, (string)pStTs($slug)));
    }

    public function getKeyStorageItem($mode_key)
    {
        $row = $this->read('ks:' . $mode_key);
        return $row !== null ? $row['value'] : null;
    }

    private function store(): FeedStore
    {
        return $this->feed ??= FeedStore::app();
    }

    # 12062026 A Redis outage is not swallowed here: the error handler turns it into the 404 page.
    private function read(string $name): ?array
    {
        return $this->store()->getJson($name);
    }
}
