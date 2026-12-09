<?php declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\components\data\DataProvider;
use template\desktop\family\blocks\FamilyBlock;
use template\desktop\family\blocks\family_article\FamilyArticle;
use template\desktop\family\blocks\family_hero\FamilyHero;
use Yii;
use yii\db\Query;

/**
 * dbHelper V2 reads on MySQL, as the family blocks call them: scope by term/taxonomy, hide drafts and future posts.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class FamilyDataTest extends Unit
{
    private const TAXONOMY = FamilyBlock::TAXONOMY_ID;

    protected DataProvider $data;
    /** @var array<string,int> */
    protected array $id = [];
    private bool $madeTaxonomy = false;

    protected function _before(): void
    {
        $this->data = new DataProvider(['method' => 'db']);
        $db = Yii::$app->db;
        $now = time();
        $this->madeTaxonomy = !(new Query())->from('{{%taxonomy}}')->where(['id' => FamilyBlock::TAXONOMY_ID])->exists();
        if ($this->madeTaxonomy) {
            $db->createCommand()->insert('{{%taxonomy}}', ['id' => FamilyBlock::TAXONOMY_ID, 'name' => 'T', 'description' => 'T', 'type' => 'category', 'lang' => 1, 'guid' => 2, 'created_at' => $now, 'updated_at' => $now])->execute();
        }
        $this->id['termA'] = $this->term('fmtest-a', FamilyBlock::TAXONOMY_ID);
        $this->id['termB'] = $this->term('fmtest-b', FamilyBlock::TAXONOMY_ID);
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

    # 12062026 Hook for the Redis twin of this test: index the rows above and swap the driver.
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
            $db->createCommand()->delete('{{%taxonomy}}', ['id' => FamilyBlock::TAXONOMY_ID])->execute();
        }
    }

    # 12062026 Newest first inside a term; draft and future posts never show.
    public function testListByTermIsNewestFirstAndSkipsDraftAndFuture(): void
    {
        $this->assertSame(['fmtest-hot', 'fmtest-old'], $this->slugs($this->list($this->id['termA'])));
    }

    # 12062026 term = 0 means every article of this site's taxonomy, not the whole table.
    public function testAllIsScopedToTheTaxonomy(): void
    {
        $this->assertSame(['fmtest-b', 'fmtest-hot', 'fmtest-old'], $this->slugs($this->list(0, 50)));
    }

    public function testMostViewedOrder(): void
    {
        $this->assertSame('fmtest-hot', $this->list(0, 1, 0, DataProvider::ORDER_VIEWS)[0]['slug']);
    }

    public function testLimitAndOffset(): void
    {
        $this->assertSame(['fmtest-old'], $this->slugs($this->list(0, 2, 2)));
    }

    public function testCount(): void
    {
        $this->assertSame(2, $this->data->countByTermV2(self::TAXONOMY, $this->id['termA']));
        $this->assertSame(3, $this->data->countByTermV2(self::TAXONOMY, 0));
    }

    public function testBySlugOnlyReturnsPublished(): void
    {
        $this->assertSame($this->id['fmtest-hot'], (int)$this->data->getObjectDetailBySlugV2('fmtest-hot')['id']);
        $this->assertNull($this->data->getObjectDetailBySlugV2('fmtest-draft'));
        $this->assertNull($this->data->getObjectDetailBySlugV2('fmtest-future'));
        $this->assertNull($this->data->getObjectDetailBySlugV2('does-not-exist'));
    }

    public function testTermLookupIsLimitedToTheSiteTaxonomy(): void
    {
        $this->assertSame('fmtest-a', $this->data->getTermByIdV2(self::TAXONOMY, $this->id['termA'])['slug']);
        $this->assertNull($this->data->getTermByIdV2(self::TAXONOMY, $this->id['other']));
        $this->assertNull($this->data->getTermBySlugV2('fmtest-other', self::TAXONOMY));
        $this->assertSame($this->id['termB'], (int)$this->data->getTermBySlugV2('fmtest-b', self::TAXONOMY)['id']);
    }

    public function testPrimaryTerm(): void
    {
        $this->assertSame($this->id['termA'], $this->data->getPrimaryTermIdV2($this->id['fmtest-hot']));
    }

    # 12092026 The hero block pads the priority list (empty here) with the newest stories.
    public function testHeroFallsBackToTheNewestStories(): void
    {
        $items = $this->callBlock(new FamilyHero(['term' => $this->id['termA'], 'number' => 3]), 'automaticItems');
        $this->assertSame(['fmtest-hot'], $this->slugs($items[1]));
        $this->assertSame(['fmtest-old'], $this->slugs($items[2]));
    }

    public function testRelatedSharesTermAndExcludesItself(): void
    {
        $items = $this->callBlock(new FamilyArticle(), 'relatedTo', $this->id['fmtest-hot'], $this->id['termA'], 6);
        $this->assertSame(['fmtest-old'], $this->slugs($items));
    }

    # 12092026 Blocks read z()->dbHelper, so the driver under test is swapped in for the call.
    private function callBlock(object $block, string $method, mixed ...$args): array
    {
        $previous = Yii::$app->get('dbHelper');
        Yii::$app->set('dbHelper', $this->data);
        try {
            return (new \ReflectionMethod($block, $method))->invoke($block, ...$args);
        } finally {
            Yii::$app->set('dbHelper', $previous);
        }
    }

    public function testThumbnailJoinsBaseAndPathWithOneSlash(): void
    {
        $this->assertSame('http://s/source/family/img-01.jpg', FamilyBlock::thumbnail($this->data->getObjectDetailBySlugV2('fmtest-hot')));
        $this->assertSame('', FamilyBlock::thumbnail([]));
    }

    private function list(int $termId, int $limit = 10, int $offset = 0, string $order = DataProvider::ORDER_LATEST): array
    {
        return $this->data->getListByTermV2(self::TAXONOMY, $termId, $limit, $offset, $order);
    }

    protected function slugs(array $rows): array
    {
        return array_column($rows, 'slug');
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
