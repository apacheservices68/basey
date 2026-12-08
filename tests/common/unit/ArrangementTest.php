<?php declare(strict_types=1);

namespace tests\common\unit;

use common\components\arrangement\ArrangementPreview;
use common\components\arrangement\ArrangementRepository;
use common\components\feed\FeedIndexer;
use common\components\feed\FeedKey;
use common\components\feed\FeedStore;
use template\desktop\family\blocks\family_hero\FamilyHero;
use template\desktop\family\blocks\family_list\FamilyList;
use template\desktop\family\services\DbArticleSource;
use template\desktop\family\services\RedisArticleSource;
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
        Yii::$app->get('rmbLayout')->messages = [];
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
        $this->assertSame([self::PAGE . '-' . self::HERO], array_map(static fn ($j) => $j->id, Yii::$app->get('rmbLayout')->jobs()));

        Yii::$app->get('rmbLayout')->messages = [];
        $this->save([self::HERO => $layout]);
        $this->assertSame([], Yii::$app->get('rmbLayout')->jobs());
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
        $this->assertSame([2], $store->getJson(FeedKey::arrangement(self::PAGE, self::HERO))['positions']);
        $this->assertSame(
            [(string)$this->id['fmtest-old'], (string)$this->id['fmtest-hot']],
            $store->rangeAll(FeedKey::arrangement(self::PAGE, self::HERO, 2)),
        );

        $this->save([]);
        $indexer->syncArrangement($job);
        $this->assertSame(0, $store->countKeys('arr:*'));
    }

    # 12082026 Both sources give the same answer: chosen order, no padding, future posts hidden.
    public function testDbAndRedisSourcesReturnThePickedArticles(): void
    {
        $this->assertNull((new DbArticleSource())->arranged(self::PAGE, self::HERO));
        $this->save([self::HERO => [1 => [$this->id['fmtest-future']], 2 => [$this->id['fmtest-old'], $this->id['fmtest-hot']]]]);

        $store = FeedStore::app();
        $indexer = new FeedIndexer($store);
        foreach (['fmtest-future', 'fmtest-old', 'fmtest-hot'] as $slug) {
            $indexer->syncArticle($this->id[$slug]);
        }
        $indexer->syncArrangement(self::PAGE . '-' . self::HERO);

        foreach ([new DbArticleSource(), new RedisArticleSource($store)] as $source) {
            $picked = $source->arranged(self::PAGE, self::HERO);
            $this->assertSame([], $picked[1], $source::class);
            $this->assertSame(['fmtest-old', 'fmtest-hot'], array_map(static fn ($a) => $a->slug, $picked[2]), $source::class);
        }
    }

    public function testBlocksDeclareTheirSlots(): void
    {
        $this->assertSame([1 => 1, 2 => 4], (new FamilyHero(['number' => 5]))->arrangementSlots());
        $this->assertSame([1 => 1, 2 => 2], (new FamilyList(['number' => 3]))->arrangementSlots());
        $this->assertSame([1 => 6], (new FamilyList(['style' => 'ranked', 'number' => 6]))->arrangementSlots());
        $this->assertSame([], (new FamilyList(['paginate' => 1]))->arrangementSlots());
    }

    public function testPreviewTokenIsSignedAndExpires(): void
    {
        $token = ArrangementPreview::token(60, 1000);
        $this->assertTrue(ArrangementPreview::isValid($token, 1000));
        $this->assertFalse(ArrangementPreview::isValid($token, 2000), 'expired');
        $this->assertFalse(ArrangementPreview::isValid('9999999999.forged', 1000));
        $this->assertFalse(ArrangementPreview::isValid('', 1000));
    }

    private function save(array $blocks): void
    {
        $this->repository->save(self::PAGE, $blocks, self::SLOTS, 1);
        # 12082026 Codeception wraps the test in a transaction: fire the commit the publisher waits for.
        Yii::$app->db->trigger(\yii\db\Connection::EVENT_COMMIT_TRANSACTION);
    }
}
