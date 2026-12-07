<?php

declare(strict_types=1);

namespace common\components\hit;

use common\components\feed\FeedIndexer;
use common\components\feed\FeedPublisher;
use Yii;

/**
 * Adds the Redis day counters to article.views (every 30 minutes, see `hit/flush`).
 *
 * # 12072026 Only the delta since the last flush is added, so running twice or overlapping never counts a hit twice.
 *
 * @author Banh Vinh
 */
final class HitFlusher
{
    public function __construct(private readonly HitStore $store)
    {
    }

    /**
     * @param string[] $dates Ymd days to scan
     * @return array{articles:int,hits:int}
     */
    public function flush(array $dates): array
    {
        if (!$this->store->lock(600)) {
            return ['articles' => 0, 'hits' => 0];
        }
        try {
            return $this->run($dates);
        } finally {
            $this->store->unlock();
        }
    }

    /**
     * @return string[] today first, then the previous days
     */
    public static function recentDates(int $days, ?int $now = null): array
    {
        $now ??= time();
        return array_map(static fn (int $i) => date('Ymd', $now - $i * 86400), range(0, max(0, $days - 1)));
    }

    private function run(array $dates): array
    {
        $deltas = [];
        $marks = [];
        foreach ($dates as $date) {
            $totals = $this->store->hash($this->store->dayKey($date));
            $done = $this->store->hash($this->store->flushedKey($date));
            foreach ($totals as $id => $count) {
                $delta = $count - ($done[$id] ?? 0);
                if ($delta > 0) {
                    $deltas[$id] = ($deltas[$id] ?? 0) + $delta;
                    $marks[$date][$id] = $count;
                }
            }
        }
        if (!$deltas) {
            return ['articles' => 0, 'hits' => 0];
        }
        $this->apply($deltas);
        foreach ($marks as $date => $values) {
            $this->store->setFlushed((string)$date, $values);
        }
        # 12072026 Bulk UPDATE skips model events, so the Redis feed (cards, "most viewed" lists) is refreshed explicitly.
        foreach (array_keys($deltas) as $id) {
            FeedPublisher::push(FeedIndexer::KIND_ARTICLE, $id);
        }
        return ['articles' => count($deltas), 'hits' => array_sum($deltas)];
    }

    /**
     * @param array<int,int> $deltas
     */
    private function apply(array $deltas): void
    {
        $db = Yii::$app->db;
        $tx = $db->beginTransaction();
        foreach ($deltas as $id => $delta) {
            $db->createCommand('UPDATE {{%article}} SET [[views]] = COALESCE([[views]], 0) + :d WHERE [[id]] = :id', [':d' => $delta, ':id' => $id])->execute();
        }
        $tx->commit();
    }
}
