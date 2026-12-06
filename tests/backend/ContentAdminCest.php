<?php declare(strict_types=1);

namespace tests\backend;

use tests\common\_support\LoadsFixtures;
use tests\Support\BackendTester;

/**
 * Backend admin grids render for an administrator and list fixture rows.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class ContentAdminCest
{
    use LoadsFixtures;

    public function _before(BackendTester $I): void
    {
        $this->loadContentFixtures($I);
        $I->amLoggedInAs(1); # 12062026 User 1 is "webmaster" (administrator) in the user fixture.
    }

    # 12062026 Article grid lists fixture titles, including drafts (admin sees everything).
    public function articleGrid(BackendTester $I): void
    {
        $I->amOnPage('/content/article/index');
        $I->seeResponseCodeIs(200);
        $I->see('Test Article One');
        $I->see('Draft Article');
    }

    # 12062026 Page grid renders.
    public function pageGrid(BackendTester $I): void
    {
        $I->amOnPage('/content/page/index');
        $I->seeResponseCodeIs(200);
        $I->see('About Fixture');
    }

    # 12062026 Category grid renders.
    public function categoryGrid(BackendTester $I): void
    {
        $I->amOnPage('/content/category/index');
        $I->seeResponseCodeIs(200);
        $I->see('News');
    }

    # 12062026 User grid renders.
    public function userGrid(BackendTester $I): void
    {
        $I->amOnPage('/user/index');
        $I->seeResponseCodeIs(200);
        $I->see('webmaster');
    }
}
