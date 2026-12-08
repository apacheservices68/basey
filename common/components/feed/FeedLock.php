<?php

declare(strict_types=1);

namespace common\components\feed;

use yii\redis\Connection;

/**
 * One consumer at a time per entity. A sync reads the old keys before it writes, so two lanes working on the
 * same article could leave it in a list it already left.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class FeedLock
{
    # 12082026 Delete only our own lock: it may have expired and been taken by another consumer.
    private const RELEASE = "if redis.call('get', KEYS[1]) == ARGV[1] then return redis.call('del', KEYS[1]) end return 0";
    private const RETRY_MICROSECONDS = 50000;

    public function __construct(
        private readonly Connection $redis,
        private readonly string $prefix = 'zyz',
        private readonly float $waitSeconds = 30.0,
        private readonly int $ttlMilliseconds = 300000,
    ) {
    }

    public static function app(): self
    {
        return new self(\Yii::$app->get('feedRedis'), (string)(env('DATA_PREFIX') ?: 'zyz'));
    }

    /**
     * @throws \RuntimeException when the entity stays busy; the job is then retried
     */
    public function run(string $name, callable $work): void
    {
        # 12082026 Outside the `feed:` namespace, so a flush job does not drop running locks.
        $key = "{$this->prefix}:lock:$name";
        $token = bin2hex(random_bytes(8));
        $this->acquire($key, $token);
        try {
            $work();
        } finally {
            $this->redis->executeCommand('EVAL', [self::RELEASE, 1, $key, $token]);
        }
    }

    private function acquire(string $key, string $token): void
    {
        $deadline = microtime(true) + $this->waitSeconds;
        while (!$this->redis->executeCommand('SET', [$key, $token, 'PX', $this->ttlMilliseconds, 'NX'])) {
            if (microtime(true) >= $deadline) {
                throw new \RuntimeException("Feed entity is busy: $key");
            }
            usleep(self::RETRY_MICROSECONDS);
        }
    }
}
