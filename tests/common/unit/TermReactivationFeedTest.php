<?php

declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\components\feed\FeedIndexer;
use common\components\feed\FeedPublisher;
use common\components\feed\FeedStore;
use tests\common\_support\RecordingQueue;
use Yii;

/**
 * Turning a term off, on, or moving it to another taxonomy must leave its article lists correct.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class TermReactivationFeedTest extends Unit
{
    private FeedStore $store;
    private FeedIndexer $indexer;
    private RecordingQueue $queue;
    private int $term;
    private int $article;

    protected function _before(): void
    {
        $this->store = FeedStore::app();
        $this->store->flush();
        $this->indexer = new FeedIndexer($this->store);
        $this->queue = Yii::$app->get('rmb');
        $db = Yii::$app->db;
        $now = time();
        $db->createCommand()->insert('{{%term}}', ['name' => 'react', 'slug' => 'react-test', 'taxonomy_id' => 1, 'description' => '', 'status' => 1, 'parent' => 0, 'order' => 0, 'created_at' => $now, 'updated_at' => $now])->execute();
        $this->term = (int)$db->getLastInsertID();
        $db->createCommand()->insert('{{%article}}', ['slug' => 'react-a', 'title' => 'react-a', 'body' => 'b', 'status' => 1, 'views' => 1, 'published_at' => $now - 60, 'created_at' => $now, 'updated_at' => $now])->execute();
        $this->article = (int)$db->getLastInsertID();
        $db->createCommand()->insert('{{%article_term}}', ['article_id' => $this->article, 'term_id' => $this->term, 'data' => 1, 'priority' => 2, 'created_at' => 1, 'updated_at' => 1])->execute();
        $this->indexer->syncTerm($this->term);
        $this->indexer->syncArticle($this->article);
        FeedPublisher::discard();
        $this->queue->clear();
    }

    protected function _after(): void
    {
        $db = Yii::$app->db;
        $db->createCommand()->delete('{{%article_term}}', ['article_id' => $this->article])->execute();
        $db->createCommand()->delete('{{%article}}', ['id' => $this->article])->execute();
        $db->createCommand()->delete('{{%term}}', ['id' => $this->term])->execute();
        FeedPublisher::discard();
        $this->queue->clear();
        $this->store->flush();
    }

    # 12082026 Sync the term like the worker does, then run every job it queued.
    private function syncTermAndDrain(): void
    {
        $this->indexer->syncTerm($this->term);
        Yii::$app->db->trigger(\yii\db\Connection::EVENT_COMMIT_TRANSACTION);
        $jobs = $this->queue->jobs();
        $this->queue->clear();
        foreach ($jobs as $job) {
            $this->indexer->sync($job->kind, $job->id);
        }
    }

    private function setTerm(array $columns): void
    {
        Yii::$app->db->createCommand()->update('{{%term}}', $columns, ['id' => $this->term])->execute();
    }

    private function listed(string $name): array
    {
        return array_map('intval', $this->store->rangeNewest($name, 0, 10, time()));
    }

    public function testReactivatedTermGetsItsArticlesBack(): void
    {
        $this->setTerm(['status' => 0]);
        $this->syncTermAndDrain();
        $this->assertSame([], $this->listed("l:t:{$this->term}"));
        $this->assertSame([], $this->listed("tp2:t:{$this->term}"), 'a hidden term keeps no list at all');

        $this->setTerm(['status' => 1]);
        $this->syncTermAndDrain();
        $this->assertSame([$this->article], $this->listed("l:t:{$this->term}"));
        $this->assertSame([$this->article], $this->listed("tp2:t:{$this->term}"));
    }

    public function testMovingATermToAnotherTaxonomyMovesItsArticles(): void
    {
        $this->setTerm(['taxonomy_id' => 2]);
        $this->syncTermAndDrain();
        $this->assertNotContains($this->article, $this->listed('l:x:1'));
        $this->assertContains($this->article, $this->listed('l:x:2'));
    }

    public function testRenamingATermQueuesNoArticleJob(): void
    {
        $this->setTerm(['name' => 'renamed']);
        $this->indexer->syncTerm($this->term);
        Yii::$app->db->trigger(\yii\db\Connection::EVENT_COMMIT_TRANSACTION);
        $this->assertSame([], $this->queue->jobs());
    }
}
