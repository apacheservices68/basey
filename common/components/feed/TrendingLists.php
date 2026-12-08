<?php

declare(strict_types=1);

namespace common\components\feed;

use common\components\hit\HitFlusher;
use common\components\hit\HitStore;

/**
 * "Most viewed in the last days" lists (v7:<scope>), summed from the daily hit counters. Rebuilt as a whole, so
 * an old favourite drops out when its hits leave the window.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class TrendingLists
{
    public const DAYS = 7;

    public function __construct(private readonly FeedStore $store, private readonly HitStore $hits)
    {
    }

    public static function app(): self
    {
        return new self(FeedStore::app(), new HitStore(\Yii::$app->get('hitRedis')));
    }

    public function rebuild(?int $now = null): void
    {
        $commands = [];
        foreach ($this->store->names('v7:*') as $stale) {
            $commands[] = $this->store->del($stale);
        }
        foreach ($this->ranked($this->hitsByArticle($now)) as $scope => $articles) {
            foreach ($articles as $id => $count) {
                $commands[] = ['ZADD', [$this->store->key(FeedKey::trending($scope)), (string)$count, (string)$id]];
            }
        }
        $this->store->atomic($commands);
    }

    /**
     * @return array<int,int> article id => hits in the window, most first
     */
    private function hitsByArticle(?int $now): array
    {
        $total = [];
        foreach (HitFlusher::recentDates(self::DAYS, $now) as $date) {
            foreach ($this->hits->hash($this->hits->dayKey($date)) as $id => $count) {
                $total[$id] = ($total[$id] ?? 0) + $count;
            }
        }
        arsort($total);
        return $total;
    }

    /**
     * An article ranks in the term and taxonomy lists it is published in; unpublished ones are in none.
     *
     * @param array<int,int> $hits
     * @return array<string,array<int,int>> scope => article id => hits
     */
    private function ranked(array $hits): array
    {
        $lists = [];
        foreach ($hits as $id => $count) {
            foreach ($this->store->members(FeedKey::memberships($id)) as $name) {
                [$kind, $scope] = explode(':', $name, 2);
                if ($kind === 'v' && count($lists[$scope] ?? []) < FeedKey::TRENDING_SIZE) {
                    $lists[$scope][$id] = $count;
                }
            }
        }
        return $lists;
    }
}
