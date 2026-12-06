<?php declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\models\Article;
use template\desktop\family\services\ArticleFeed;
use Yii;
use yii\db\Query;

/**
 * ArticleFeed reads straight from MySQL: scope by term/taxonomy, hide drafts and future posts.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class ArticleFeedTest extends Unit
{
    protected ArticleFeed $feed;
    /** @var array<string,int> */
    protected array $id = [];
    private bool $madeTaxonomy = false;

    protected function _before(): void
    {
        $this->feed = new ArticleFeed(new \template\desktop\family\services\DbArticleSource());
        $db = Yii::$app->db;
        $now = time();
        $this->madeTaxonomy = !(new Query())->from('{{%taxonomy}}')->where(['id' => ArticleFeed::TAXONOMY_ID])->exists();
        if ($this->madeTaxonomy) {
            $db->createCommand()->insert('{{%taxonomy}}', ['id' => ArticleFeed::TAXONOMY_ID, 'name' => 'T', 'description' => 'T', 'type' => 'category', 'lang' => 1, 'guid' => 2, 'created_at' => $now, 'updated_at' => $now])->execute();
        }
        $this->id['termA'] = $this->term('fmtest-a', ArticleFeed::TAXONOMY_ID);
        $this->id['termB'] = $this->term('fmtest-b', ArticleFeed::TAXONOMY_ID);
        $this->id['other'] = $this->term('fmtest-other', 1);

        # slug => [term, views, published offset (s), status]
        $rows = [
            'fmtest-old'    => ['termA', 10, -7200, 1],
            'fmtest-hot'    => ['termA', 99, -3600, 1],
            'fmtest-b'      => ['termB', 5, -1800, 1],
            'fmtest-draft'  => ['termA', 1, -600, 0],
            'fmtest-future' => ['termA', 1, 86400, 1],
            'fmtest-alien'  => ['other', 500, -300, 1],
        ];
        foreach ($rows as $slug => [$term, $views, $offset, $status]) {
            $db->createCommand()->insert('{{%article}}', [
                'slug' => $slug, 'title' => "Title $slug", 'body' => '<p>b</p>', 'excerpt' => 'e', 'status' => $status,
                'views' => $views, 'published_at' => $now + $offset, 'created_at' => $now, 'updated_at' => $now,
                'thumbnail_base_url' => 'http://s/source/', 'thumbnail_path' => 'family/img-01.jpg',
            ])->execute();
            $articleId = (int)$db->getLastInsertID();
            $this->id[$slug] = $articleId;
            $db->createCommand()->insert('{{%article_term}}', ['term_id' => $this->id[$term], 'article_id' => $articleId, 'data' => 1, 'created_at' => $now, 'updated_at' => $now])->execute();
        }
        $this->afterFixtures();
    }

    # 12062026 Hook for the Redis twin of this test: index the rows above and swap the feed source.
    protected function afterFixtures(): void
    {
    }

    protected function _after(): void
    {
        $db = Yii::$app->db;
        $ids = (new Query())->select('id')->from('{{%article}}')->where(['like', 'slug', 'fmtest-', false])->column();
        $db->createCommand()->delete('{{%article_term}}', ['article_id' => $ids])->execute();
        $db->createCommand()->delete('{{%article}}', ['id' => $ids])->execute();
        $db->createCommand()->delete('{{%term}}', ['like', 'slug', 'fmtest-', false])->execute();
        if ($this->madeTaxonomy) {
            $db->createCommand()->delete('{{%taxonomy}}', ['id' => ArticleFeed::TAXONOMY_ID])->execute();
        }
    }

    # 12062026 Newest first inside a term; draft and future posts never show.
    public function testListByTermIsNewestFirstAndSkipsDraftAndFuture(): void
    {
        $slugs = array_map(static fn (Article $a) => $a->slug, $this->feed->list($this->id['termA']));
        $this->assertSame(['fmtest-hot', 'fmtest-old'], $slugs);
    }

    # 12062026 term = 0 means every article of this site's taxonomy, not the whole table.
    public function testAllIsScopedToTheTaxonomy(): void
    {
        $slugs = array_map(static fn (Article $a) => $a->slug, $this->feed->list(0, 50));
        $this->assertSame(['fmtest-b', 'fmtest-hot', 'fmtest-old'], $slugs);
        $this->assertNotContains('fmtest-alien', $slugs);
    }

    public function testMostViewedOrder(): void
    {
        $first = $this->feed->list(0, 1, 0, ArticleFeed::ORDER_VIEWS)[0];
        $this->assertSame('fmtest-hot', $first->slug);
    }

    public function testLimitAndOffset(): void
    {
        $page2 = $this->feed->list(0, 2, 2);
        $this->assertCount(1, $page2);
        $this->assertSame('fmtest-old', $page2[0]->slug);
    }

    public function testCount(): void
    {
        $this->assertSame(2, $this->feed->count($this->id['termA']));
        $this->assertSame(3, $this->feed->count(0));
    }

    public function testBySlugOnlyReturnsPublished(): void
    {
        $this->assertSame($this->id['fmtest-hot'], (int)$this->feed->bySlug('fmtest-hot')->id);
        $this->assertNull($this->feed->bySlug('fmtest-draft'));
        $this->assertNull($this->feed->bySlug('fmtest-future'));
        $this->assertNull($this->feed->bySlug('does-not-exist'));
    }

    public function testRelatedSharesTermAndExcludesItself(): void
    {
        $slugs = array_map(static fn (Article $a) => $a->slug, $this->feed->related($this->feed->bySlug('fmtest-hot')));
        $this->assertSame(['fmtest-old'], $slugs);
    }

    public function testTermLookupIsLimitedToTheSiteTaxonomy(): void
    {
        $this->assertSame('fmtest-a', $this->feed->term($this->id['termA'])->slug);
        $this->assertNull($this->feed->term($this->id['other']));
        $this->assertNull($this->feed->termBySlug('fmtest-other'));
        $this->assertSame($this->id['termB'], (int)$this->feed->termBySlug('fmtest-b')->id);
    }

    public function testPrimaryTerm(): void
    {
        $this->assertSame($this->id['termA'], (int)$this->feed->primaryTerm($this->id['fmtest-hot'])->id);
    }

    public function testThumbnailJoinsBaseAndPathWithOneSlash(): void
    {
        $this->assertSame('http://s/source/family/img-01.jpg', ArticleFeed::thumbnail($this->feed->bySlug('fmtest-hot')));
        $this->assertSame('', ArticleFeed::thumbnail(new Article()));
    }

    private function term(string $slug, int $taxonomy): int
    {
        $now = time();
        Yii::$app->db->createCommand()->insert('{{%term}}', [
            'name' => $slug, 'slug' => $slug, 'description' => '', 'order' => 0, 'status' => 1, 'parent' => 0,
            'taxonomy_id' => $taxonomy, 'created_at' => $now, 'updated_at' => $now,
        ])->execute();
        return (int)Yii::$app->db->getLastInsertID();
    }
}
