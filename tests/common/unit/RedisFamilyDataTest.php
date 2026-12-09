<?php declare(strict_types=1);

namespace tests\common\unit;

use common\components\data\DataProvider;
use common\components\feed\FeedIndexer;
use common\components\feed\FeedStore;

/**
 * Same contract as FamilyDataTest, but the rows are indexed by FeedIndexer and read back from Redis
 * (feed database 15, prefix zyztest). Proves the Redis read model answers exactly like MySQL.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class RedisFamilyDataTest extends FamilyDataTest
{
    private FeedStore $store;

    protected function afterFixtures(): void
    {
        $this->store = FeedStore::app();
        $this->store->flush();
        $indexer = new FeedIndexer($this->store);
        foreach (['termA', 'termB', 'other'] as $t) {
            $indexer->syncTerm($this->id[$t]);
        }
        foreach ($this->id as $slug => $id) {
            if (str_starts_with($slug, 'fmtest-')) {
                $indexer->syncArticle($id);
            }
        }
        # 12062026 No MySQL fallback here: every answer must come from Redis.
        $this->data = new DataProvider(['method' => 'redis']);
    }

    protected function _after(): void
    {
        parent::_after();
        $this->store->flush();
    }
}
