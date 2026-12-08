<?php

declare(strict_types=1);

namespace common\components\feed;

use Yii;
use yii\db\Connection;

/**
 * Queues FeedJobs on RabbitMQ (the queue is chosen by FeedLane). Inside a DB transaction the push waits for COMMIT,
 * so the worker never reads rows that are not visible yet; a rollback drops the pending jobs.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class FeedPublisher
{
    /** @var array<string,array{0:string,1:string|int,2:FeedLane}> */
    private static array $pending = [];
    private static bool $hooked = false;

    public static function push(string $kind, string|int $id = 0): void
    {
        $db = Yii::$app->db;
        # 12062026 Same entity saved twice in one request/transaction is one job.
        self::$pending["$kind:$id"] = [$kind, $id, FeedLane::for($kind)];
        if ($db->getTransaction()?->getIsActive()) {
            self::hook($db);
            return;
        }
        self::flush();
    }

    public static function flush(): void
    {
        $jobs = self::$pending;
        self::$pending = [];
        foreach ($jobs as [$kind, $id, $lane]) {
            $lane->push(new FeedJob(['kind' => $kind, 'id' => $id]));
        }
        # 12062026 Refresh the domain map cache file now, unless the batch is only articles (they never change the map).
        array_filter($jobs, static fn ($j) => !in_array($j[0], [FeedIndexer::KIND_ARTICLE, FeedIndexer::KIND_ARRANGEMENT], true)) && \common\components\app\AppRegistry::rebuild();
    }

    public static function discard(): void
    {
        self::$pending = [];
    }

    private static function hook(Connection $db): void
    {
        if (self::$hooked) {
            return;
        }
        self::$hooked = true;
        $db->on(Connection::EVENT_COMMIT_TRANSACTION, static function () {
            self::$hooked = false;
            self::flush();
        });
        $db->on(Connection::EVENT_ROLLBACK_TRANSACTION, static function () {
            self::$hooked = false;
            self::discard();
        });
    }
}
