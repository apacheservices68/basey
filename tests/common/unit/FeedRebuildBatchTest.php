<?php

declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\components\feed\FeedJob;
use common\components\feed\RebuildBatchJob;
use tests\common\_support\RecordingQueue;
use Yii;

/**
 * A full rebuild walks the ids batch by batch through the bulk lane instead of queuing everything at once.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class FeedRebuildBatchTest extends Unit
{
    private const PREFIX = 'zz.batch.';

    private RecordingQueue $queue;

    protected function _before(): void
    {
        $this->queue = Yii::$app->get('rmbBulk');
        $this->queue->clear();
        foreach (range(1, 5) as $i) {
            Yii::$app->db->createCommand()->insert('{{%key_storage_item}}', ['key' => self::PREFIX . $i, 'value' => 'v', 'created_at' => 1, 'updated_at' => 1])->execute();
        }
    }

    protected function _after(): void
    {
        Yii::$app->db->createCommand()->delete('{{%key_storage_item}}', ['like', 'key', self::PREFIX . '%', false])->execute();
        $this->queue->clear();
    }

    # 12082026 Run the chain like a FIFO consumer would, remembering the largest backlog.
    public function testChainVisitsEveryIdOnceAndKeepsTheBacklogSmall(): void
    {
        $pending = [new RebuildBatchJob(['kinds' => ['key', 'apps'], 'size' => 2])];
        $done = [];
        $backlog = 0;
        while ($job = array_shift($pending)) {
            if ($job instanceof FeedJob) {
                $done[] = "{$job->kind}:{$job->id}";
                continue;
            }
            $this->queue->clear();
            $job->execute($this->queue);
            array_push($pending, ...$this->queue->jobs());
            $backlog = max($backlog, count($pending));
        }
        $mine = array_values(array_filter($done, static fn (string $d) => str_starts_with($d, 'key:' . self::PREFIX)));
        $this->assertSame(array_map(static fn (int $i) => 'key:' . self::PREFIX . $i, range(1, 5)), $mine);
        $this->assertSame(array_unique($done), $done);
        $this->assertSame('apps:0', end($done), 'kinds run in the given order');
        $this->assertLessThanOrEqual(3, $backlog, 'one batch plus the next step');
    }
}
