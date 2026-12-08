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
        $jobs = $this->queue->jobs();
        $this->assertCount(1, $jobs, 'one first step, not one job per row');
        $this->assertInstanceOf(\common\components\feed\RebuildBatchJob::class, $jobs[0]);
        $this->assertSame(['apps', 'key'], $jobs[0]->kinds);
    }

    public function testFlushQueuesAFlushJob(): void
    {
        $this->controller()->actionFlush();
        $jobs = $this->queue->jobs();
        $this->assertCount(1, $jobs);
        $this->assertSame(FeedIndexer::KIND_FLUSH, $jobs[0]->kind);
    }

    public function testRebuildByIdUsesTheUrgentLane(): void
    {
        $urgent = Yii::$app->get('rmb');
        $urgent->clear();
        $controller = $this->controller('article');
        $controller->ids = '5, 9';
        $controller->actionRebuild();
        $this->assertSame(['article:5', 'article:9'], array_map(static fn ($j) => "{$j->kind}:{$j->id}", $urgent->jobs()));
        $this->assertSame([], $this->queue->jobs(), 'nothing goes to the bulk lane');
        $urgent->clear();
    }

    public function testRebuildByIdNeedsOneKind(): void
    {
        $controller = $this->controller();
        $controller->ids = '5';
        $this->expectException(\InvalidArgumentException::class);
        $controller->actionRebuild();
    }

    public function testUnknownKindFails(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->controller('nope')->actionRebuild();
    }
}
