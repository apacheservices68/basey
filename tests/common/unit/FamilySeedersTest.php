<?php declare(strict_types=1);

namespace tests\common\unit;

use backend\modules\pb\models\pb\DynamicPage;
use backend\modules\pb\models\pb\DynamicPageBlock;
use common\components\app\AppRegistry;
use common\models\App;
use common\models\Article;
use common\models\User;
use console\components\family\ArticleSeeder;
use console\components\family\SiteSeeder;
use Codeception\Test\Unit;
use template\desktop\family\blocks\FamilyBlock;
use Yii;
use yii\db\Query;

/**
 * End to end data setup of the afamily site against the test database.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class FamilySeedersTest extends Unit
{
    private const SENTINEL = 'fmseed-sentinel';

    protected function _before(): void
    {
        if (!Yii::$app->db->schema->getTableSchema('{{%dynamic_page}}')) {
            $this->markTestSkipped('page builder tables missing: run migrate with @backend/modules/pb/migrates');
        }
        # 12062026 Block::beforeSave takes the creator from the logged in user outside the console.
        Yii::$app->user->setIdentity(new User(['id' => 1]));
        $this->cleanup();
        $now = time();
        Yii::$app->db->createCommand()->insert('{{%article}}', ['slug' => self::SENTINEL, 'title' => 'S', 'body' => 'b', 'status' => 1, 'published_at' => $now - 10, 'created_at' => $now, 'updated_at' => $now])->execute();
    }

    protected function _after(): void
    {
        $this->cleanup();
        Yii::$app->user->setIdentity(null);
    }

    private function cleanup(): void
    {
        (new SiteSeeder())->reset();
        (new ArticleSeeder('', ['x']))->reset();
        Article::deleteAll(['slug' => self::SENTINEL]);
        AppRegistry::flush();
    }

    private function articles(): ArticleSeeder
    {
        return new ArticleSeeder('http://s/source', ['a.jpg', 'b.jpg', 'c.jpg']);
    }

    public function testArticleSeederCreatesTermsAndLinkedArticles(): void
    {
        $result = $this->articles()->seed(3);
        $this->assertSame(['terms' => 7, 'articles' => 21], $result);
        $this->assertSame(7, (int)(new Query())->from('{{%term}}')->where(['taxonomy_id' => FamilyBlock::TAXONOMY_ID])->count());
        $this->assertSame(21, (int)(new Query())->from('{{%article}}')->where(['guid' => ArticleSeeder::MARKER])->count());
        # every article has exactly one primary term link
        $this->assertSame(21, (int)(new Query())->from('{{%article_term}}')->where(['data' => 1])
            ->andWhere(['article_id' => (new Query())->select('id')->from('{{%article}}')->where(['guid' => ArticleSeeder::MARKER])])->count());
    }

    public function testArticleSeederIsIdempotent(): void
    {
        $this->articles()->seed(3);
        $second = $this->articles()->seed(3);
        $this->assertSame(0, $second['articles']);
        $this->assertSame(7, (int)(new Query())->from('{{%term}}')->where(['taxonomy_id' => FamilyBlock::TAXONOMY_ID])->count());
    }

    public function testSeededArticlesAreReadableThroughTheFeed(): void
    {
        $this->articles()->seed(3);
        $data = new \common\components\data\DataProvider(['method' => 'db']);
        $taxonomy = FamilyBlock::TAXONOMY_ID;
        $this->assertSame(21, $data->countByTermV2($taxonomy, 0));
        $term = $data->getTermBySlugV2('giao-duc', $taxonomy);
        $this->assertSame(3, $data->countByTermV2($taxonomy, (int)$term['id']));
        $article = $data->getListByTermV2($taxonomy, (int)$term['id'], 1)[0];
        $this->assertStringStartsWith('http://s/source/family/', FamilyBlock::thumbnail($article));
        $this->assertStringContainsString('<h2>', $data->getObjectDetailBySlugV2($article['slug'])['body']);
    }

    public function testResetKeepsForeignData(): void
    {
        $this->articles()->seed(2);
        (new ArticleSeeder('', ['x']))->reset();
        $this->assertSame(0, (int)(new Query())->from('{{%article}}')->where(['guid' => ArticleSeeder::MARKER])->count());
        $this->assertSame(0, (int)(new Query())->from('{{%term}}')->where(['taxonomy_id' => FamilyBlock::TAXONOMY_ID])->count());
        $this->assertTrue((new Query())->from('{{%article}}')->where(['slug' => self::SENTINEL])->exists());
    }

    public function testSiteSeederBuildsAppMenuBlocksAndPages(): void
    {
        $this->articles()->seed(2);
        $result = (new SiteSeeder())->seed();
        $this->assertSame(['pages' => 10, 'blocks' => 16], $result);

        $app = App::findOne(['slug' => SiteSeeder::APP_SLUG]);
        $this->assertSame(SiteSeeder::DOMAIN, $app->domain);
        $this->assertSame(SiteSeeder::APP_SLUG, AppRegistry::build()['http://' . SiteSeeder::DOMAIN]);
        $this->assertSame(SiteSeeder::APP_SLUG, AppRegistry::build()['http://' . SiteSeeder::INTERNAL_DOMAIN]);

        $menu = json_decode((string)(new Query())->select('items')->from('{{%widget_menu}}')->where(['key' => SiteSeeder::MENU_KEY])->scalar(), true);
        $this->assertCount(8, $menu);
        $this->assertSame('/giao-duc.htm', $menu[1]['url']);
    }

    # 12062026 Home needs all four regions, category pages must be named {app}-{term slug} with the category layout type.
    public function testPagesHaveTheExpectedLayoutAndPlacements(): void
    {
        $this->articles()->seed(2);
        (new SiteSeeder())->seed();

        $home = DynamicPage::findOne(['slug' => 'afamily-home']);
        $this->assertSame('family', $home->layout);
        $this->assertSame('main', $home->display_type);
        $regions = (new Query())->select('region')->from('{{%dynamic_page_block}}')->where(['page_id' => $home->id])->distinct()->column();
        sort($regions);
        $this->assertEquals([0, 1, 2, 3], $regions);

        foreach (['giao-duc', 'lam-dep', 'am-thuc', 'suc-khoe', 'gia-dinh', 'giai-tri', 'du-lich'] as $slug) {
            $page = DynamicPage::findOne(['slug' => 'afamily-' . $slug]);
            $this->assertNotNull($page, $slug);
            $this->assertSame('category', $page->display_type);
        }
        $this->assertSame('detail', DynamicPage::findOne(['slug' => 'afamily-detail'])->display_type);
    }

    public function testSiteSeederIsIdempotent(): void
    {
        $this->articles()->seed(2);
        (new SiteSeeder())->seed();
        $placements = (int)DynamicPageBlock::find()->count();
        $blocks = (int)(new Query())->from('{{%block}}')->where(['like', 'name', '[afamily]%', false])->count();
        (new SiteSeeder())->seed();
        $this->assertSame($placements, (int)DynamicPageBlock::find()->count());
        $this->assertSame($blocks, (int)(new Query())->from('{{%block}}')->where(['like', 'name', '[afamily]%', false])->count());
        $this->assertSame(2, (int)App::find()->where(['slug' => SiteSeeder::APP_SLUG])->count());
    }

    public function testSiteResetRemovesEverythingItCreated(): void
    {
        $this->articles()->seed(2);
        (new SiteSeeder())->seed();
        (new SiteSeeder())->reset();
        $this->assertSame(0, (int)DynamicPage::find()->where(['like', 'slug', 'afamily-%', false])->count());
        $this->assertSame(0, (int)(new Query())->from('{{%block}}')->where(['like', 'name', '[afamily]%', false])->count());
        $this->assertFalse((new Query())->from('{{%widget_menu}}')->where(['key' => SiteSeeder::MENU_KEY])->exists());
        $this->assertNull(App::findOne(['slug' => SiteSeeder::APP_SLUG]));
    }
}
