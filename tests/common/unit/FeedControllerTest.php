<?php declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\components\feed\FeedIndexer;
use console\controllers\FeedController;
use tests\common\_support\RecordingQueue;
use Yii;

/**
 * feed/rebuild and feed/flush only enqueue jobs (RabbitMQ is the single writer).
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class FeedControllerTest extends Unit
{
    private RecordingQueue $queue;

    protected function _before(): void
    {
        $this->queue = Yii::$app->get('rmbBulk');
        $this->queue->clear();
    }

    private function controller(string $kinds = 'all'): FeedController
    {
        $c = new class('feed', Yii::$app) extends FeedController {
            public function stdout($string, ...$args)
            {
                return 0;
            }
        };
        $c->kinds = $kinds;
        return $c;
    }

    public function testRebuildQueuesJobsButWritesNothing(): void
    {
        $this->controller('apps,key')->actionRebuild();
        $kinds = array_map(static fn ($j) => $j->kind, $this->queue->jobs());
        $this->assertContains('apps', $kinds);
        $this->assertSame(['apps', 'key'], array_values(array_unique($kinds)));
    }

    public function testFlushQueuesAFlushJob(): void
    {
        $this->controller()->actionFlush();
        $jobs = $this->queue->jobs();
        $this->assertCount(1, $jobs);
        $this->assertSame(FeedIndexer::KIND_FLUSH, $jobs[0]->kind);
    }

    public function testUnknownKindFails(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->controller('nope')->actionRebuild();
    }
}
