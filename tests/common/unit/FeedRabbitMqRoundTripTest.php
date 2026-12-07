<?php declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\components\feed\FeedJob;
use common\components\feed\FeedStore;
use Yii;

/**
 * Real broker round trip: a FeedJob is serialized onto a RabbitMQ queue, consumed by the yii2-queue consumer
 * and written to Redis. Skipped when RabbitMQ is not reachable.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class FeedRabbitMqRoundTripTest extends Unit
{
    private const QUEUE = 'zyz_tests_roundtrip';

    private FeedStore $store;

    protected function _before(): void
    {
        $this->store = FeedStore::app();
        $this->store->flush();
    }

    protected function _after(): void
    {
        $this->store->flush();
        $this->dropQueue();
    }

    # 12072026 The consumer is stopped by an exception before it acks, so the job returns to the queue; without this every run left one more message behind.
    private function dropQueue(): void
    {
        try {
            $connection = new \PhpAmqpLib\Connection\AMQPStreamConnection(
                (string)getenv('QUEUE_HOST'), (int)getenv('QUEUE_PORT'), (string)getenv('QUEUE_USER'), (string)getenv('QUEUE_AUTH'), (string)getenv('QUEUE_VHOST'),
            );
            $connection->channel()->queue_delete(self::QUEUE);
            $connection->close();
        } catch (\Throwable) {
            # 12072026 Broker not reachable: the test was skipped anyway.
        }
    }

    public function testJobTravelsThroughRabbitMqIntoRedis(): void
    {
        $real = require YII_APP_BASE_PATH . '/common/config/base.php';
        $config = $real['components']['rmb'];
        # 12062026 A private queue name so this test never steals messages of the real worker.
        $config['queueName'] = self::QUEUE;
        /** @var \yii\queue\amqp_interop\Queue $queue */
        try {
            $queue = Yii::createObject($config);
            $queue->push(new FeedJob(['kind' => 'apps', 'id' => 0]));
        } catch (\Throwable $e) {
            $this->markTestSkipped('RabbitMQ not reachable: ' . $e->getMessage());
        }
        $this->assertNull($this->store->getJson('apps'), 'pushing alone must not write Redis');
        # 12062026 listen() never returns, so the consumer is stopped by an exception right after the job ran.
        # 12062026 Leftovers of earlier runs may sit in this private queue: stop only after our own job ran.
        $queue->on(\yii\queue\Queue::EVENT_AFTER_EXEC, static function ($event) {
            if (($event->job->kind ?? null) === 'apps') {
                throw new \RuntimeException('job consumed');
            }
        });
        try {
            $queue->listen();
        } catch (\RuntimeException $e) {
            $this->assertSame('job consumed', $e->getMessage());
        }
        $this->assertIsArray($this->store->getJson('apps')['map'] ?? null);
    }
}
