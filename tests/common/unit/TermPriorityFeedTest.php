<?php

declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\components\feed\FeedIndexer;
use common\components\feed\FeedStore;
use common\models\Article;
use common\models\ArticleTerm;

/**
 * The Redis read model keeps one list per term and priority level (tp<level>:t:<term>) next to the term data.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class TermPriorityFeedTest extends Unit
{
    private FeedStore $store;
    private int $term;
    /** @var int[] */
    private array $articles = [];

    protected function _before(): void
    {
        $this->store = FeedStore::app();
        $this->store->flush();
        \Yii::$app->db->createCommand()->insert('{{%term}}', [
            'name' => 'tpf', 'description' => '', 'order' => 0, 'parent' => 0, 'slug' => 'tpf-test', 'taxonomy_id' => 1, 'status' => 1, 'created_at' => time(), 'updated_at' => time(),
        ])->execute();
        $this->term = (int)\Yii::$app->db->getLastInsertID();
    }

    protected function _after(): void
    {
        ArticleTerm::deleteAll(['article_id' => $this->articles]);
        Article::deleteAll(['id' => $this->articles]);
        \Yii::$app->db->createCommand()->delete('{{%term}}', ['id' => $this->term])->execute();
        $this->store->flush();
    }

    private function published(int $priority): int
    {
        $article = new Article([
            'title' => 'tpf ' . uniqid(), 'content' => 'x', 'status' => Article::STATUS_PUBLISHED, 'published_at' => time() - 100,
            'terms' => [$this->term], 'term' => $this->term, 'termPriority' => [$this->term => $priority],
        ]);
        $this->assertTrue($article->save(), json_encode($article->errors));
        $this->articles[] = (int)$article->id;
        (new FeedIndexer($this->store))->syncArticle((int)$article->id);
        return (int)$article->id;
    }

    private function listed(string $name): array
    {
        return array_map('intval', $this->store->rangeNewest($name, 0, 20, time()));
    }

    # 12072026 Each level has its own list inside the term; normal articles are in none of them.
    public function testArticlesLandInTheirLevelList(): void
    {
        $normal = $this->published(0);
        $one = $this->published(1);
        $two = $this->published(2);

        $this->assertSame([$one], $this->listed("tp1:t:{$this->term}"));
        $this->assertSame([$two], $this->listed("tp2:t:{$this->term}"));
        $this->assertContains($normal, $this->listed("l:t:{$this->term}"));
        $this->assertNotContains($normal, $this->listed("tp1:t:{$this->term}"));
    }

    # 12072026 Changing the level moves the article between lists on the next sync.
    public function testChangingLevelMovesTheArticle(): void
    {
        $id = $this->published(1);
        $article = Article::findOne($id);
        $article->terms = [$this->term];
        $article->term = $this->term;
        $article->termPriority = [$this->term => 3];
        $this->assertTrue($article->save());
        (new FeedIndexer($this->store))->syncArticle($id);

        $this->assertSame([], $this->listed("tp1:t:{$this->term}"));
        $this->assertSame([$id], $this->listed("tp3:t:{$this->term}"));
    }

    # 12072026 The article json carries the priority of every term for readers that need it.
    public function testArticleJsonCarriesTermPriority(): void
    {
        $id = $this->published(2);
        $terms = $this->store->getJson("art:$id")['_terms'];

        $this->assertSame(2, (int)$terms[0]['priority']);
        $this->assertSame(1, (int)$terms[0]['data']);
    }
}
