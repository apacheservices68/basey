<?php declare(strict_types=1);

namespace tests\frontend;

use tests\common\_support\LoadsFixtures;
use tests\Support\FrontendTester;

/**
 * Frontend articles: listing and detail respect publish rules.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class ArticleCest
{
    use LoadsFixtures;

    public function _before(FrontendTester $I): void
    {
        $this->loadContentFixtures($I);
    }

    # 12062026 Listing shows published articles only.
    public function listShowsPublishedOnly(FrontendTester $I): void
    {
        $I->amOnPage('/article/index.htm');
        $I->seeResponseCodeIs(200);
        $I->see('Test Article One');
        $I->see('Test Article Two');
        $I->dontSee('Draft Article');
        $I->dontSee('Future Article');
    }

    # 12062026 Detail page renders title and body.
    public function viewPublishedArticle(FrontendTester $I): void
    {
        $I->amOnPage('/article/view/test-article-1.htm');
        $I->seeResponseCodeIs(200);
        $I->see('Test Article One');
        $I->see('Fixture body text');
    }

    # 12062026 Drafts, future articles and unknown slugs are 404.
    public function hiddenArticlesAre404(FrontendTester $I): void
    {
        foreach (['draft-article', 'future-article', 'does-not-exist'] as $slug) {
            $I->amOnPage('/article/view/' . $slug . '.htm');
            $I->seeResponseCodeIs(404);
        }
    }
}
