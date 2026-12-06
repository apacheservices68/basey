<?php

declare(strict_types=1);

namespace common\components\data;

use common\components\feed\FeedStore;

/**
 * DATA_DRIVER=redis: pages, blocks, apps, terms and key-storage items are read from the Redis read model
 * that FeedJob builds from RabbitMQ. Everything else still inherits the MySQL implementation of DbLayer.
 *
 * # 12062026 Replaces the old RedisLayer (written for a schema that no longer exists). Nothing here writes.
 * # 12062026 On a miss (worker not run yet) it falls back to MySQL and logs a warning, unless DATA_FEED_FALLBACK=0.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class RedisCacheLayer extends DbLayer
{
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
            return $this->miss($key, fn () => parent::getPageDetail($param, $mode, $bc));
        }
        if ($bc) {
            bc($page);
        }
        return $page;
    }

    public function getBlockDetail($id = 0): ?array
    {
        $block = $this->read('block:' . (int)$id);
        return $block ?? $this->miss('block:' . (int)$id, fn () => parent::getBlockDetail($id));
    }

    /**
     * @return array region => block ids when $region is -1, otherwise the block details of that region
     */
    public function getPageBlocks($id, $region = -1)
    {
        $data = $this->read('pageblocks:' . (int)$id);
        if ($data === null) {
            return $this->miss('pageblocks:' . (int)$id, fn () => parent::getPageBlocks($id, $region));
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
        return $data['map'] ?? $this->miss('apps', fn () => parent::getApps($type));
    }

    public function getTermDetail($param, $mode = 'id')
    {
        $key = ($mode == 'id' && is_numeric($param)) ? 'termfull:' . (int)$param : 'termfullslug:' . (string)pStTs($param);
        return $this->read($key) ?? $this->miss($key, fn () => parent::getTermDetail($param, $mode));
    }

    public function getKeyStorageItem($mode_key)
    {
        $row = $this->read('ks:' . $mode_key);
        return $row !== null ? $row['value'] : $this->miss('ks:' . $mode_key, fn () => parent::getKeyStorageItem($mode_key));
    }

    private function store(): FeedStore
    {
        return $this->feed ??= FeedStore::app();
    }

    private function read(string $name): ?array
    {
        try {
            return $this->store()->getJson($name);
        } catch (\Throwable $e) {
            \Yii::error('Feed redis unavailable: ' . $e->getMessage(), __METHOD__);
            return null;
        }
    }

    # 12062026 A miss is only a "worker has not run yet" signal while the feed is empty. Once the apps entry exists
    # the feed is built, so an unknown page/term/key is a genuine not-found and MySQL is not asked again.
    private function miss(string $name, callable $fallback): mixed
    {
        if (!filter_var(env('DATA_FEED_FALLBACK', '1'), FILTER_VALIDATE_BOOLEAN) || $this->feedIsBuilt()) {
            return null;
        }
        \Yii::warning("Feed miss $name, reading MySQL", __METHOD__);
        return $fallback();
    }

    private function feedIsBuilt(): bool
    {
        try {
            return $this->store()->getString('apps') !== null;
        } catch (\Throwable) {
            return false;
        }
    }
}
