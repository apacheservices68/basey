<?php

declare(strict_types=1);

namespace common\components\feed;

use yii\base\BaseObject;
use yii\queue\RetryableJobInterface;

/**
 * One step of a full rebuild: queue the FeedJobs of the next page of ids, then queue the next step behind them.
 * The bulk lane is first in, first out, so it holds about one batch and kinds are rebuilt in the given order.
 * A restarted worker resumes from the step that was not finished.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class RebuildBatchJob extends BaseObject implements RetryableJobInterface
{
    /** @var string[] kinds still to rebuild, the first one is the current one */
    public array $kinds = [];
    public string|int|null $after = null;
    public int $size = 500;

    public function execute($queue): void
    {
        $kind = $this->kinds[0] ?? null;
        if ($kind === null) {
            return;
        }
        $ids = (new FeedSource())->ids($kind, $this->after, $this->size);
        foreach ($ids as $id) {
            FeedLane::Bulk->push(new FeedJob(['kind' => $kind, 'id' => $id]));
        }
        $this->next($ids);
    }

    private function next(array $ids): void
    {
        $more = count($ids) === $this->size;
        $kinds = $more ? $this->kinds : array_slice($this->kinds, 1);
        if ($kinds) {
            FeedLane::Bulk->push(new self(['kinds' => $kinds, 'after' => $more ? end($ids) : null, 'size' => $this->size]));
        }
    }

    public function getTtr(): int
    {
        return 300;
    }

    # 12082026 A retry queues some ids twice, which is harmless: every sync is idempotent.
    public function canRetry($attempt, $error): bool
    {
        return !($error instanceof \InvalidArgumentException) && $attempt < 5;
    }
}
