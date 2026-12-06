<?php declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\models\Article;
use common\models\Page;
use tests\common\fixtures\ArticleCategoryFixture;
use tests\common\fixtures\ArticleFixture;
use tests\common\fixtures\PageFixture;

/**
 * Article and Page query scopes against fixture data.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class ContentModelTest extends Unit
{
    # 12062026 Fixtures are loaded and unloaded around every test by the Yii2 module.
    public function _fixtures(): array
    {
        return [
            'article_category' => ['class' => ArticleCategoryFixture::class, 'dataFile' => codecept_root_dir() . 'tests/common/fixtures/data/article_category.php'],
            'article'          => ['class' => ArticleFixture::class, 'dataFile' => codecept_root_dir() . 'tests/common/fixtures/data/article.php'],
            'page'             => ['class' => PageFixture::class, 'dataFile' => codecept_root_dir() . 'tests/common/fixtures/data/page.php'],
        ];
    }

    # 12062026 published() hides drafts and articles scheduled in the future.
    public function testPublishedScopeHidesDraftAndFuture(): void
    {
        $slugs = Article::find()->published()->select('slug')->orderBy('id')->column();
        $this->assertSame(['test-article-1', 'test-article-2'], $slugs);
    }

    # 12062026 Unpublished rows still exist in the table.
    public function testAllArticlesAreStored(): void
    {
        $this->assertSame(4, (int) Article::find()->count());
    }

    # 12062026 Status labels are exposed for the admin grid.
    public function testArticleStatusLabels(): void
    {
        $this->assertArrayHasKey(Article::STATUS_PUBLISHED, Article::statuses());
        $this->assertArrayHasKey(Article::STATUS_DRAFT, Article::statuses());
    }

    # 12062026 Only published pages are visible.
    public function testPublishedPages(): void
    {
        $slugs = Page::find()->where(['status' => Page::STATUS_PUBLISHED])->select('slug')->column();
        $this->assertSame(['about-fixture'], $slugs);
    }

    # 12062026 A new article can be created through the model and gets timestamps/slug rules applied.
    public function testCreateArticle(): void
    {
        $article = new Article([
            'title' => 'Created In Test', 'body' => 'Body', 'category_id' => 1,
            'status' => Article::STATUS_DRAFT, 'published_at' => time(),
        ]);
        $this->assertTrue($article->save(), json_encode($article->errors));
        $this->assertNotEmpty($article->slug);
        $this->assertNotEmpty($article->created_at);
    }
}
