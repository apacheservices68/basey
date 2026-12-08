<?php

declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\components\feed\FeedReader;
use common\components\feed\FeedStore;
use common\components\feed\TrendingLists;
use common\components\hit\HitStore;
use Yii;

/**
 * "Most viewed" shows this week's favourites first, then the all-time order.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class TrendingFeedTest extends Unit
{
    private const NOW = 2000000000;

    private FeedStore $store;
    private HitStore $hits;

    protected function _before(): void
    {
        $this->store = FeedStore::app();
        $this->store->flush();
        Yii::$app->get('hitRedis')->executeCommand('FLUSHDB');
        $this->hits = new HitStore(Yii::$app->get('hitRedis'));
        # 12082026 Article 1 is the all-time favourite, 3 the least viewed.
        foreach ([1 => 900, 2 => 50, 3 => 10] as $id => $views) {
            $this->store->atomic([
                $this->store->set("card:$id", ['id' => $id, 'slug' => "t$id", 'title' => "T$id", 'published_at' => self::NOW - 100 + $id, 'views' => $views]),
                ['ZADD', [$this->store->key('v:t:5'), (string)$views, (string)$id]],
                ['SADD', [$this->store->key("m:$id"), 'l:t:5', 'v:t:5']],
            ]);
        }
    }

    protected function _after(): void
    {
        $this->store->flush();
        Yii::$app->get('hitRedis')->executeCommand('FLUSHDB');
    }

    private function hit(int $article, int $times, int $daysAgo): void
    {
        for ($i = 0; $i < $times; $i++) {
            $this->hits->record($article, "visitor-$daysAgo-$i", self::NOW - $daysAgo * 86400);
        }
    }

    private function mostViewed(int $limit = 10, int $offset = 0): array
    {
        $list = (new FeedReader($this->store, self::NOW))->articles(5, $limit, $offset, FeedReader::ORDER_VIEWS);
        return array_map('intval', array_column($list['items'], 'id'));
    }

    public function testThisWeekComesFirstAndOldHitsDoNotCount(): void
    {
        $this->assertSame([1, 2, 3], $this->mostViewed(), 'no hits yet: all-time order');
        $this->hit(3, 3, 1);
        $this->hit(2, 1, 6);
        $this->hit(1, 5, 8);
        (new TrendingLists($this->store, $this->hits))->rebuild(self::NOW);

        $this->assertSame([3, 2, 1], $this->mostViewed());
        $this->assertSame([2, 1], $this->mostViewed(2, 1), 'paging runs across both lists');
    }

    public function testAListWithoutRecentHitsIsRemoved(): void
    {
        $this->hit(3, 1, 0);
        $lists = new TrendingLists($this->store, $this->hits);
        $lists->rebuild(self::NOW);
        $lists->rebuild(self::NOW + 30 * 86400);
        $this->assertSame([], $this->store->names('v7:*'));
    }
}
