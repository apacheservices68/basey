<?php

declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\components\feed\FeedLane;
use common\components\feed\FeedLock;
use common\components\feed\FeedPublisher;
use Yii;

/**
 * Jobs are routed to a queue by urgency, and one entity is handled by one consumer at a time.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class FeedLaneTest extends Unit
{
    protected function _before(): void
    {
        $this->reset();
    }

    protected function _after(): void
    {
        unset(Yii::$app->params['feed.bulk']);
        $this->reset();
    }

    private function reset(): void
    {
        FeedPublisher::discard();
        foreach (FeedLane::cases() as $lane) {
            Yii::$app->get($lane->value)->clear();
        }
    }

    /**
     * @return string[] "kind:id" of the jobs waiting in a lane
     */
    private function queued(FeedLane $lane): array
    {
        return array_map(static fn ($j) => "{$j->kind}:{$j->id}", Yii::$app->get($lane->value)->jobs());
    }

    private function publish(): void
    {
        FeedPublisher::push('article', 7);
        FeedPublisher::push('page', 3);
        Yii::$app->db->trigger(\yii\db\Connection::EVENT_COMMIT_TRANSACTION);
    }

    public function testEditorChangesAreSplitIntoContentAndLayout(): void
    {
        $this->publish();
        $this->assertSame(['article:7'], $this->queued(FeedLane::Content));
        $this->assertSame(['page:3'], $this->queued(FeedLane::Layout));
        $this->assertSame([], $this->queued(FeedLane::Bulk));
    }

    public function testBulkContextSendsEverythingToTheBulkLane(): void
    {
        Yii::$app->params['feed.bulk'] = true;
        $this->publish();
        $this->assertSame(['article:7', 'page:3'], $this->queued(FeedLane::Bulk));
        $this->assertSame([], $this->queued(FeedLane::Content));
    }

    public function testABusyEntityIsRefusedAndFreedAfterwards(): void
    {
        $lock = new FeedLock(Yii::$app->get('feedRedis'), 'zyztest', 0.1);
        $ran = [];
        $lock->run('article:1', function () use ($lock, &$ran): void {
            try {
                $lock->run('article:1', static fn () => null);
            } catch (\RuntimeException) {
                $ran[] = 'refused';
            }
            $lock->run('article:2', static function () use (&$ran): void {
                $ran[] = 'other entity';
            });
        });
        $lock->run('article:1', static function () use (&$ran): void {
            $ran[] = 'free again';
        });
        $this->assertSame(['refused', 'other entity', 'free again'], $ran);
    }
}
