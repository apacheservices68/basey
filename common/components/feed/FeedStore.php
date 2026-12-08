<?php

declare(strict_types=1);

namespace common\components\feed;

use yii\redis\Connection;

/**
 * Thin typed wrapper over the dedicated feed Redis database (component `feedRedis`).
 *
 * # 12062026 All values are JSON strings; lists are sorted sets of ids. Only FeedIndexer writes here.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class FeedStore
{
    public function __construct(private readonly Connection $redis, private readonly string $prefix = 'zyz')
    {
    }

    public static function app(?string $prefix = null): self
    {
        return new self(\Yii::$app->get('feedRedis'), $prefix ?? (string)(env('DATA_PREFIX') ?: 'zyz'));
    }

    public function key(string $name): string
    {
        return $this->prefix . ':feed:' . $name;
    }

    public function cmd(string $command, string ...$args): mixed
    {
        return $this->redis->executeCommand($command, $args);
    }

    public function getJson(string $name): ?array
    {
        $raw = $this->cmd('GET', $this->key($name));
        $data = is_string($raw) ? json_decode($raw, true) : null;
        return is_array($data) ? $data : null;
    }

    public function getString(string $name): ?string
    {
        $raw = $this->cmd('GET', $this->key($name));
        return is_string($raw) ? $raw : null;
    }

    /**
     * @param string[] $names
     * @return array<string,array|null> name => decoded json
     */
    public function mgetJson(array $names): array
    {
        if (!$names) {
            return [];
        }
        $rows = $this->redis->executeCommand('MGET', array_map($this->key(...), $names));
        $out = [];
        foreach (array_values($names) as $i => $name) {
            $data = isset($rows[$i]) ? json_decode((string)$rows[$i], true) : null;
            $out[$name] = is_array($data) ? $data : null;
        }
        return $out;
    }

    /**
     * Run write commands atomically (MULTI/EXEC) so readers never see a half-updated article.
     *
     * @param array<int,array{0:string,1:array<int,string>}> $commands
     */
    public function atomic(array $commands): void
    {
        if (!$commands) {
            return;
        }
        $this->redis->executeCommand('MULTI');
        try {
            foreach ($commands as [$name, $args]) {
                $this->redis->executeCommand($name, $args);
            }
        } catch (\Throwable $e) {
            $this->redis->executeCommand('DISCARD');
            throw $e;
        }
        $this->redis->executeCommand('EXEC');
    }

    public function set(string $name, array|string $value): array
    {
        return ['SET', [$this->key($name), is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : $value]];
    }

    public function del(string ...$names): array
    {
        return ['DEL', array_map($this->key(...), $names)];
    }

    /**
     * @return string[] ids, newest first, only entries published before $now
     */
    public function rangeNewest(string $name, int $offset, int $limit, int $now): array
    {
        $rows = $this->redis->executeCommand('ZREVRANGEBYSCORE', [$this->key($name), '(' . $now, '-inf', 'LIMIT', $offset, $limit]);
        return array_map('strval', $rows ?: []);
    }

    /**
     * @return string[] priority article ids of a scope: level 1 first, newest first inside a level
     */
    public function prioritizedIds(string $scope, int $limit, int $now): array
    {
        $ids = [];
        foreach (FeedKey::PRIORITY_LEVELS as $level) {
            if (count($ids) >= $limit) {
                break;
            }
            $ids = array_merge($ids, $this->rangeNewest(FeedKey::prioritized($level, $scope), 0, $limit - count($ids), $now));
        }
        return $ids;
    }

    /**
     * @return string[] this week's most viewed first (v7), then the all-time order, no duplicates
     */
    public function mostViewedIds(string $scope, int $offset, int $limit): array
    {
        $week = $this->rangeTop(FeedKey::trending($scope), 0, FeedKey::TRENDING_SIZE);
        $all = $this->rangeTop(FeedKey::mostViewed($scope), 0, $offset + $limit + count($week));
        return array_slice(array_values(array_unique(array_merge($week, $all))), $offset, $limit);
    }

    public function count(string $name): int
    {
        return (int)$this->redis->executeCommand('ZCARD', [$this->key($name)]);
    }

    public function countBefore(string $name, int $now): int
    {
        return (int)$this->redis->executeCommand('ZCOUNT', [$this->key($name), '-inf', '(' . $now]);
    }

    /**
     * @return string[]
     */
    public function rangeTop(string $name, int $offset, int $limit): array
    {
        $rows = $this->redis->executeCommand('ZREVRANGE', [$this->key($name), $offset, $offset + $limit - 1]);
        return array_map('strval', $rows ?: []);
    }

    /**
     * @return string[] every member of a sorted set, lowest score first
     */
    public function rangeAll(string $name): array
    {
        return array_map('strval', $this->redis->executeCommand('ZRANGE', [$this->key($name), 0, -1]) ?: []);
    }

    /**
     * @return string[]
     */
    public function members(string $name): array
    {
        return array_map('strval', $this->redis->executeCommand('SMEMBERS', [$this->key($name)]) ?: []);
    }

    public function hget(string $name, string $field): ?string
    {
        $v = $this->redis->executeCommand('HGET', [$this->key($name), $field]);
        return is_string($v) ? $v : null;
    }

    /**
     * @return string[] key names matching a pattern, without the `<prefix>:feed:` part (SCAN, never KEYS)
     */
    public function names(string $pattern): array
    {
        $skip = strlen($this->key(''));
        $found = [];
        $cursor = '0';
        do {
            [$cursor, $keys] = $this->redis->executeCommand('SCAN', [$cursor, 'MATCH', $this->key($pattern), 'COUNT', 500]);
            foreach ($keys as $key) {
                $found[substr($key, $skip)] = true;
            }
        } while ((string)$cursor !== '0');
        return array_keys($found);
    }

    /**
     * Delete every key of this prefix (SCAN, never KEYS).
     */
    public function flush(): int
    {
        $deleted = 0;
        $cursor = '0';
        do {
            [$cursor, $keys] = $this->redis->executeCommand('SCAN', [$cursor, 'MATCH', $this->prefix . ':feed:*', 'COUNT', 500]);
            if ($keys) {
                $deleted += (int)$this->redis->executeCommand('DEL', $keys);
            }
        } while ((string)$cursor !== '0');
        return $deleted;
    }

    public function countKeys(string $pattern = '*'): int
    {
        $total = 0;
        $cursor = '0';
        do {
            [$cursor, $keys] = $this->redis->executeCommand('SCAN', [$cursor, 'MATCH', $this->prefix . ':feed:' . $pattern, 'COUNT', 500]);
            $total += count($keys);
        } while ((string)$cursor !== '0');
        return $total;
    }
}
