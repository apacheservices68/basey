<?php declare(strict_types=1);

namespace tests\api;

use tests\common\_support\LoadsFixtures;
use tests\Support\ApiTester;

/**
 * API with a valid key (access_token of fixture user "user").
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class ArticleApiCest
{
    use LoadsFixtures;

    private const KEY = 'Q1M6dPrGpzBWOnGf2NbkEMLntSCDhchuVKDGOUWC';

    public function _before(ApiTester $I): void
    {
        $this->loadContentFixtures($I);
        $I->haveHttpHeader('X-Api-Key', self::KEY);
        $I->haveHttpHeader('Accept', 'application/json');
    }

    # 12062026 Authenticated user endpoint returns the key owner.
    public function userEndpoint(ApiTester $I): void
    {
        $I->amOnPage('/v1/user');
        $I->seeResponseCodeIs(200);
        $I->see('user');
    }

    # 12062026 Article collection exposes published articles only.
    public function articleList(ApiTester $I): void
    {
        $I->amOnPage('/v1/article');
        $I->seeResponseCodeIs(200);
        $I->see('test-article-1');
        $I->dontSee('draft-article');
    }

    # 12062026 Single article by id.
    public function articleView(ApiTester $I): void
    {
        $I->amOnPage('/v1/article/view?id=1');
        $I->seeResponseCodeIs(200);
        $I->see('Test Article One');
    }

    # 12062026 Draft article is not exposed.
    public function draftIs404(ApiTester $I): void
    {
        $I->amOnPage('/v1/article/view?id=3');
        $I->seeResponseCodeIs(404);
    }
}
