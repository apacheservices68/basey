<?php

declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\components\feed\CacheTags;
use common\components\feed\FeedIndexer;
use common\components\feed\FeedStore;
use common\components\feed\NextRevalidator;
use Yii;

/**
 * After the worker writes Redis it tells web-next which cached answers are stale.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class FeedRevalidateTest extends Unit
{
    /** @var string[][] */
    private array $sent = [];

    protected function _after(): void
    {
        FeedStore::app()->flush();
    }

    private function revalidator(int $status = 200): NextRevalidator
    {
        return new NextRevalidator('http://next/api/revalidate', 's', function (string $url, string $secret, string $body) use ($status): int {
            $this->sent[] = json_decode($body, true)['tags'];
            return $status;
        });
    }

    public function testArticleTagsCoverTheOldAndTheNewPlace(): void
    {
        $old = ['slug' => 'a', '_terms' => [['term_id' => 1, 'taxonomy_id' => 2]]];
        $new = ['slug' => 'b', '_terms' => [['term_id' => '3', 'taxonomy_id' => '2']]];
        $this->assertSame(
            ['article:a', 'articles:{"term":1}', 'articles:{"taxonomy":2}', 'article:b', 'articles:{"term":3}'],
            CacheTags::article($old, $new),
        );
        $this->assertSame([], CacheTags::article(null, null));
    }

    public function testPageTagsUseTheAppAndItsHosts(): void
    {
        $domains = ['http://news.localhost' => 'news', 'https://news.localhost' => 'news'];
        $this->assertSame(['page:news:404-page', 'page:news.localhost:404-page'], CacheTags::pages(['news-404-page'], $domains));
    }

    public function testSyncingAnArticleSendsItsTags(): void
    {
        Yii::$app->db->createCommand()->insert('{{%article}}', ['slug' => 'reval-a', 'title' => 'reval-a', 'body' => 'b', 'status' => 1, 'published_at' => 1, 'created_at' => 1, 'updated_at' => 1])->execute();
        $id = (int)Yii::$app->db->getLastInsertID();
        try {
            (new FeedIndexer(FeedStore::app(), [], $this->revalidator()))->sync(FeedIndexer::KIND_ARTICLE, $id);
            $this->assertSame([['article:reval-a']], $this->sent);
        } finally {
            Yii::$app->db->createCommand()->delete('{{%article}}', ['id' => $id])->execute();
        }
    }

    public function testSyncingAMenuSendsItsTag(): void
    {
        (new FeedIndexer(FeedStore::app(), [], $this->revalidator()))->sync(FeedIndexer::KIND_MENU, 'zz.menu');
        $this->assertSame([['menu:zz.menu']], $this->sent);
    }

    public function testAFailureDoesNotThrowAndPausesFurtherCalls(): void
    {
        $revalidator = $this->revalidator(0);
        $revalidator->revalidate(['a']);
        $revalidator->revalidate(['b']);
        $this->assertSame([['a']], $this->sent);
    }
}
