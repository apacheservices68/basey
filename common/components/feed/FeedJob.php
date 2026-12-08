<?php

declare(strict_types=1);

namespace common\components\feed;

use yii\base\BaseObject;
use yii\queue\RetryableJobInterface;

/**
 * RabbitMQ job: rebuild one entity of the Redis read model. The ONLY writer of the feed.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class FeedJob extends BaseObject implements RetryableJobInterface
{
    public string $kind = '';
    public string|int $id = 0;

    public function execute($queue): void
    {
        FeedLock::app()->run("{$this->kind}:{$this->id}", fn () => FeedIndexer::app()->sync($this->kind, $this->id));
    }

    public function getTtr(): int
    {
        return 300;
    }

    # 12062026 A bad payload can never succeed, everything else (redis/db hiccup) is retried a few times only.
    # A failed flush is never retried: the retry would run after the rebuild jobs queued behind it and wipe the new data.
    public function canRetry($attempt, $error): bool
    {
        return $this->kind !== FeedIndexer::KIND_FLUSH && !($error instanceof \InvalidArgumentException) && $attempt < 5;
    }
}
