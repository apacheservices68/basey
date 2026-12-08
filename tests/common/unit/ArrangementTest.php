<?php declare(strict_types=1);

namespace tests\common\unit;

use common\components\arrangement\ArrangementRepository;
use common\components\feed\FeedIndexer;
use common\components\feed\FeedStore;
use Yii;

/**
 * "Xếp trang": storage rules and the Redis keys the worker builds from them. Reuses the article rows of ArticleFeedTest.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class ArrangementTest extends ArticleFeedTest
{
    private const PAGE = 990001;
    private const HERO = 990002;
    private const SLOTS = [self::HERO => [1 => 1, 2 => 2]];

    private ArrangementRepository $repository;

    protected function afterFixtures(): void
    {
        $this->repository = new ArrangementRepository();
        FeedStore::app()->flush();
        Yii::$app->get('rmb')->messages = [];
    }

    protected function _after(): void
    {
        parent::_after();
        Yii::$app->db->createCommand()->delete(ArrangementRepository::TABLE, ['page_id' => self::PAGE])->execute();
        FeedStore::app()->flush();
    }

    public function testSaveKeepsOrderAndQueuesOneJobPerChangedBlock(): void
    {
        $layout = [1 => [$this->id['fmtest-b']], 2 => [$this->id['fmtest-old'], $this->id['fmtest-hot']]];
        $this->save([self::HERO => $layout]);
        $this->assertSame($layout, $this->repository->ofBlock(self::PAGE, self::HERO));
        $this->assertSame([self::PAGE . '-' . self::HERO], array_map(static fn ($j) => $j->id, Yii::$app->get('rmb')->jobs()));

        Yii::$app->get('rmb')->messages = [];
        $this->save([self::HERO => $layout]);
        $this->assertSame([], Yii::$app->get('rmb')->jobs());
    }

    public function testUnlockedEmptyBlockIsRememberedAndLockingRemovesIt(): void
    {
        $this->save([self::HERO => []]);
        $this->assertSame([], $this->repository->ofBlock(self::PAGE, self::HERO));
        $this->save([]);
        $this->assertNull($this->repository->ofBlock(self::PAGE, self::HERO));
    }

    public function testRejectsOverflowDuplicateDraftAndForeignBlock(): void
    {
        $a = $this->id['fmtest-b'];
        $b = $this->id['fmtest-old'];
        foreach ([
            'overflow' => [self::HERO => [1 => [$a, $b]]],
            'unknown position' => [self::HERO => [3 => [$a]]],
            'duplicate' => [self::HERO => [1 => [$a], 2 => [$a]]],
            'draft' => [self::HERO => [1 => [$this->id['fmtest-draft']]]],
            'foreign block' => [123 => [1 => [$a]]],
        ] as $case => $blocks) {
            try {
                $this->save($blocks);
                $this->fail("$case was accepted");
            } catch (\InvalidArgumentException) {
                $this->assertNull($this->repository->ofBlock(self::PAGE, self::HERO), $case);
            }
        }
    }

    public function testIndexerWritesMarkerAndOrderedSetsAndCleansThemUp(): void
    {
        $store = FeedStore::app();
        $indexer = new FeedIndexer($store);
        $job = self::PAGE . '-' . self::HERO;
        $this->save([self::HERO => [2 => [$this->id['fmtest-old'], $this->id['fmtest-hot']]]]);
        $indexer->syncArrangement($job);
        $this->assertSame([2], $store->getJson(FeedIndexer::arrangementKey(self::PAGE, self::HERO))['positions']);
        $this->assertSame(
            [(string)$this->id['fmtest-old'], (string)$this->id['fmtest-hot']],
            $store->rangeAll(FeedIndexer::arrangementKey(self::PAGE, self::HERO, 2)),
        );

        $this->save([]);
        $indexer->syncArrangement($job);
        $this->assertSame(0, $store->countKeys('arr:*'));
    }

    private function save(array $blocks): void
    {
        $this->repository->save(self::PAGE, $blocks, self::SLOTS, 1);
        # 12082026 Codeception wraps the test in a transaction: fire the commit the publisher waits for.
        Yii::$app->db->trigger(\yii\db\Connection::EVENT_COMMIT_TRANSACTION);
    }
}
