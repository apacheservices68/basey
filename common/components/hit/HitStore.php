<?php

declare(strict_types=1);

namespace common\components\hit;

use yii\redis\Connection;

/**
 * Hit counters in Redis only (component `hitRedis`).
 *
 * - `hit:seen:{article}:{visitor}`  string, SET NX EX: one visitor counts once per window
 * - `hit:d:{Ymd}`                  hash article id => hits of that day (the source for week/month rankings later)
 * - `hit:f:{Ymd}`                  hash article id => hits already added to article.views
 *
 * @author Banh Vinh
 */
final class HitStore
{
    public const WINDOW = 1800;
    public const KEEP_DAYS = 40;

    public function __construct(private readonly Connection $redis, private readonly int $window = self::WINDOW)
    {
    }

    public function dayKey(string $date): string
    {
        return 'hit:d:' . $date;
    }

    public function flushedKey(string $date): string
    {
        return 'hit:f:' . $date;
    }

    # 12072026 Returns true when the hit counted (first one of this visitor inside the window).
    public function record(int $articleId, string $visitor, int $time): bool
    {
        $first = $this->redis->executeCommand('SET', ["hit:seen:$articleId:$visitor", '1', 'NX', 'EX', $this->window]);
        if (!$first) {
            return false;
        }
        $day = $this->dayKey(date('Ymd', $time));
        $this->redis->executeCommand('HINCRBY', [$day, (string)$articleId, 1]);
        $this->redis->executeCommand('EXPIRE', [$day, self::KEEP_DAYS * 86400]);
        return true;
    }

    /**
     * @return array<int,int> article id => value
     */
    public function hash(string $key): array
    {
        $flat = $this->redis->executeCommand('HGETALL', [$key]) ?: [];
        $out = [];
        for ($i = 0; $i + 1 < count($flat); $i += 2) {
            $out[(int)$flat[$i]] = (int)$flat[$i + 1];
        }
        return $out;
    }

    /**
     * @param array<int,int> $values
     */
    public function setFlushed(string $date, array $values): void
    {
        $key = $this->flushedKey($date);
        $args = [$key];
        foreach ($values as $id => $count) {
            array_push($args, (string)$id, (string)$count);
        }
        $this->redis->executeCommand('HSET', $args);
        $this->redis->executeCommand('EXPIRE', [$key, self::KEEP_DAYS * 86400]);
    }

    public function lock(int $seconds): bool
    {
        return (bool)$this->redis->executeCommand('SET', ['hit:lock:flush', '1', 'NX', 'EX', $seconds]);
    }

    public function unlock(): void
    {
        $this->redis->executeCommand('DEL', ['hit:lock:flush']);
    }
}
