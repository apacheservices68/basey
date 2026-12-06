<?php declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\components\app\AppRegistry;
use common\components\data\RedisCacheLayer;
use common\components\feed\FeedIndexer;
use common\components\feed\FeedJob;
use common\components\feed\FeedPublisher;
use common\components\feed\FeedStore;
use common\models\Article;
use tests\common\_support\RecordingQueue;
use Yii;
use yii\db\Query;

/**
 * The feed workflow: model events -> RabbitMQ jobs (recorded) -> FeedIndexer -> Redis -> RedisCacheLayer.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class FeedSyncTest extends Unit
{
    private FeedStore $store;
    private FeedIndexer $indexer;
    private RecordingQueue $queue;
    /** @var int[] */
    private array $articles = [];

    protected function _before(): void
    {
        $this->store = FeedStore::app();
        $this->store->flush();
        $this->indexer = new FeedIndexer($this->store);
        $this->queue = Yii::$app->get('rmb');
        $this->queue->clear();
        $now = time();
        $this->taxonomy = !(new Query())->from('{{%taxonomy}}')->where(['id' => 2])->exists();
        if ($this->taxonomy) {
            Yii::$app->db->createCommand()->insert('{{%taxonomy}}', ['id' => 2, 'name' => 'T', 'description' => 'T', 'type' => 'category', 'lang' => 1, 'guid' => 2, 'created_at' => $now, 'updated_at' => $now])->execute();
        }
    }

    private bool $taxonomy = false;

    protected function _after(): void
    {
        $db = Yii::$app->db;
        $db->createCommand()->delete('{{%article_term}}', ['article_id' => $this->articles])->execute();
        $db->createCommand()->delete('{{%article}}', ['id' => $this->articles])->execute();
        $db->createCommand()->delete('{{%term}}', ['like', 'slug', 'fsync-', false])->execute();
        if ($this->taxonomy) {
            $db->createCommand()->delete('{{%taxonomy}}', ['id' => 2])->execute();
        }
        $this->store->flush();
        $this->queue->clear();
    }

    private function article(string $slug, int $status = 1): int
    {
        $now = time();
        Yii::$app->db->createCommand()->insert('{{%article}}', [
            'slug' => $slug, 'title' => $slug, 'body' => 'b', 'status' => $status, 'views' => 3,
            'published_at' => $now - 60, 'created_at' => $now, 'updated_at' => $now,
        ])->execute();
        return $this->articles[] = (int)Yii::$app->db->getLastInsertID();
    }

    private function term(string $slug): int
    {
        $now = time();
        Yii::$app->db->createCommand()->insert('{{%term}}', ['name' => $slug, 'slug' => $slug, 'taxonomy_id' => 2, 'description' => '', 'status' => 1, 'parent' => 0, 'order' => 0, 'created_at' => $now, 'updated_at' => $now])->execute();
        return (int)Yii::$app->db->getLastInsertID();
    }

    private function link(int $articleId, int $termId): void
    {
        Yii::$app->db->createCommand()->insert('{{%article_term}}', ['article_id' => $articleId, 'term_id' => $termId, 'data' => 1, 'created_at' => 1, 'updated_at' => 1])->execute();
    }

    # 12062026 Codeception wraps every test in a transaction, so the job is held until "commit": we fire that event by hand.
    private function commit(): void
    {
        Yii::$app->db->trigger(\yii\db\Connection::EVENT_COMMIT_TRANSACTION);
    }

    public function testSavingAnArticleQueuesOneJobAndWritesNothingToRedis(): void
    {
        $article = new Article(['slug' => 'fsync-one', 'title' => 'Fsync one', 'body' => 'x', 'category_id' => 1, 'status' => 1]);
        $article->save(false);
        $this->articles[] = (int)$article->id;
        $this->assertCount(0, $this->queue->jobs(), 'held until the transaction commits');
        $this->commit();
        $jobs = $this->queue->jobs();
        $this->assertCount(1, $jobs);
        $this->assertInstanceOf(FeedJob::class, $jobs[0]);
        $this->assertSame(['article', (string)$article->id], [$jobs[0]->kind, (string)$jobs[0]->id]);
        $this->assertSame(0, $this->store->countKeys('*'), 'a web request must never write the feed itself');
    }

    public function testDeletingAnArticleQueuesAJobToo(): void
    {
        $article = new Article(['slug' => 'fsync-del', 'title' => 'Fsync del', 'body' => 'x', 'category_id' => 1]);
        $article->save(false);
        $this->commit();
        $this->queue->clear();
        $article->delete();
        $this->commit();
        $this->assertCount(1, $this->queue->jobs());
    }

    public function testJobsWaitForCommitAndAreDeduplicated(): void
    {
        FeedPublisher::push('article', 7);
        FeedPublisher::push('article', 7);
        FeedPublisher::push('page', 3);
        $this->assertCount(0, $this->queue->jobs(), 'nothing is sent before COMMIT');
        $this->commit();
        $this->assertCount(2, $this->queue->jobs());
    }

    public function testRollbackDropsPendingJobs(): void
    {
        FeedPublisher::push('article', 9);
        Yii::$app->db->trigger(\yii\db\Connection::EVENT_ROLLBACK_TRANSACTION);
        $this->commit();
        $this->assertCount(0, $this->queue->jobs());
    }

    public function testIndexerPutsArticleInTermAndTaxonomyLists(): void
    {
        $a = $this->article('fsync-a');
        $t = $this->term('fsync-t');
        $this->link($a, $t);
        $this->indexer->syncArticle($a);
        $now = time();
        $this->assertSame([(string)$a], $this->store->rangeNewest("l:t:$t", 0, 10, $now));
        $this->assertSame([(string)$a], $this->store->rangeNewest('l:x:2', 0, 10, $now));
        $this->assertSame('fsync-a', $this->store->getJson("card:$a")['slug']);
    }

    public function testMovingAnArticleToAnotherTermRemovesItFromTheOldList(): void
    {
        $a = $this->article('fsync-move');
        $t1 = $this->term('fsync-t1');
        $t2 = $this->term('fsync-t2');
        $this->link($a, $t1);
        $this->indexer->syncArticle($a);
        Yii::$app->db->createCommand()->update('{{%article_term}}', ['term_id' => $t2], ['article_id' => $a])->execute();
        $this->indexer->syncArticle($a);
        $now = time();
        $this->assertSame([], $this->store->rangeNewest("l:t:$t1", 0, 10, $now));
        $this->assertSame([(string)$a], $this->store->rangeNewest("l:t:$t2", 0, 10, $now));
    }

    public function testUnpublishedOrDeletedArticleDisappears(): void
    {
        $a = $this->article('fsync-gone');
        $this->link($a, $this->term('fsync-g'));
        $this->indexer->syncArticle($a);
        Yii::$app->db->createCommand()->update('{{%article}}', ['status' => 0], ['id' => $a])->execute();
        $this->indexer->syncArticle($a);
        $this->assertNull($this->store->getJson("card:$a"));
        $this->assertNull($this->store->hget('artslug', 'fsync-gone'));
        $this->assertSame([], $this->store->rangeNewest('l:x:2', 0, 10, time()));
        $this->assertSame([], $this->store->members("m:$a"));
    }

    public function testArticleWithoutTermsOrMetaDoesNotBreakTheJob(): void
    {
        $a = $this->article('fsync-bare');
        $this->indexer->syncArticle($a);
        $this->assertSame('fsync-bare', $this->store->getJson("art:$a")['slug']);
    }

    public function testSyncIsIdempotent(): void
    {
        $a = $this->article('fsync-idem');
        $this->link($a, $this->term('fsync-i'));
        $this->indexer->syncArticle($a);
        $this->indexer->syncArticle($a);
        $this->assertCount(1, $this->store->rangeNewest('l:x:2', 0, 10, time()));
    }

    public function testUnknownKindIsRejectedWithoutRetry(): void
    {
        $job = new FeedJob(['kind' => 'nope', 'id' => 1]);
        try {
            $job->execute(null);
            $this->fail('expected exception');
        } catch (\InvalidArgumentException $e) {
            $this->assertFalse($job->canRetry(1, $e));
        }
        $this->assertTrue($job->canRetry(1, new \RuntimeException('redis down')));
        $this->assertFalse($job->canRetry(5, new \RuntimeException('redis down')));
    }

    public function testFlushRemovesOnlyThisPrefix(): void
    {
        $this->indexer->syncApps();
        $this->assertSame(1, $this->store->countKeys('*'));
        $this->indexer->sync(FeedIndexer::KIND_FLUSH, 0);
        $this->assertSame(0, $this->store->countKeys('*'));
    }

    public function testLayerReadsAppsTermsAndKeyStorageFromRedis(): void
    {
        $this->indexer->syncApps();
        $t = $this->term('fsync-layer');
        $this->indexer->syncTerm($t);
        Yii::$app->db->createCommand()->insert('{{%key_storage_item}}', ['key' => 'fsync.key', 'value' => 'hello', 'created_at' => 1, 'updated_at' => 1])->execute();
        $this->indexer->syncKey('fsync.key');
        $layer = new RedisCacheLayer();
        try {
            $this->assertSame(AppRegistry::domains(true), $layer->getApps());
            $this->assertSame('fsync-layer', $layer->getTermDetail('fsync-layer', 'slug')['slug']);
            $this->assertSame('hello', $layer->getKeyStorageItem('fsync.key'));
        } finally {
            Yii::$app->db->createCommand()->delete('{{%key_storage_item}}', ['key' => 'fsync.key'])->execute();
        }
    }

    public function testBuiltFeedTreatsUnknownKeysAsNotFound(): void
    {
        $layer = new RedisCacheLayer();
        $this->indexer->syncApps();
        $this->assertNull($layer->getKeyStorageItem('fsync.absent'));
        $this->assertNull($layer->getBlockDetail(999999));
    }
}
