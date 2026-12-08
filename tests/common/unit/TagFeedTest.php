<?php

declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\components\feed\FeedIndexer;
use common\components\feed\FeedPublisher;
use common\components\feed\FeedReader;
use common\components\feed\FeedStore;
use common\models\Article;
use common\models\Tag;
use Yii;

/**
 * Articles saved with tags appear in the list of each tag, and tags can be looked up by slug.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class TagFeedTest extends Unit
{
    private FeedStore $store;
    private FeedIndexer $indexer;
    private ?Article $article = null;

    protected function _before(): void
    {
        $this->store = FeedStore::app();
        $this->store->flush();
        $this->indexer = new FeedIndexer($this->store);
    }

    protected function _after(): void
    {
        $this->article?->delete();
        Tag::deleteAll(['like', 'name', 'tagfeed']);
        FeedPublisher::discard();
        $this->store->flush();
    }

    private function save(string $tags): Article
    {
        $this->article ??= new Article(['title' => 'tag feed', 'slug' => 'tag-feed', 'body' => 'x', 'category_id' => 1, 'status' => 1, 'published_at' => time() - 60]);
        $this->article->tagNames = $tags;
        $this->assertTrue($this->article->save(false));
        $this->indexer->syncArticle((int)$this->article->id);
        return $this->article;
    }

    private function tagged(string $name): array
    {
        $tag = Tag::findOne(['name' => $name]);
        $this->indexer->syncTag((int)$tag->id);
        $reader = new FeedReader($this->store);
        $found = $reader->tagBySlug((string)$tag->slug);
        $this->assertSame($name, $found['name']);
        return array_map('intval', array_column($reader->taggedArticles((int)$found['id'], 10, 0)['items'], 'id'));
    }

    public function testArticleFollowsItsTags(): void
    {
        $id = (int)$this->save('tagfeed one, tagfeed two')->id;
        $this->assertSame([$id], $this->tagged('tagfeed one'));
        $this->assertSame([$id], $this->tagged('tagfeed two'));

        $this->save('tagfeed two');
        $this->assertSame([], $this->tagged('tagfeed one'));
        $this->assertSame([$id], $this->tagged('tagfeed two'));
    }

    public function testDeletedTagDisappears(): void
    {
        $this->save('tagfeed gone');
        $tag = Tag::findOne(['name' => 'tagfeed gone']);
        $this->indexer->syncTag((int)$tag->id);
        $slug = (string)$tag->slug;
        $tag->delete();
        $this->indexer->syncTag((int)$tag->id);
        $this->assertNull((new FeedReader($this->store))->tagBySlug($slug));
        $this->assertSame([], $this->store->names("l:g:{$tag->id}"));
    }

    public function testSavingATagQueuesAJob(): void
    {
        Yii::$app->get('rmbLayout')->clear();
        $tag = new Tag(['name' => 'tagfeed job']);
        $this->assertTrue($tag->save());
        Yii::$app->db->trigger(\yii\db\Connection::EVENT_COMMIT_TRANSACTION);
        $this->assertSame(["tag:{$tag->id}"], array_map(static fn ($j) => "{$j->kind}:{$j->id}", Yii::$app->get('rmbLayout')->jobs()));
        Yii::$app->get('rmbLayout')->clear();
    }
}
