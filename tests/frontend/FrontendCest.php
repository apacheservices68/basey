<?php declare(strict_types=1);

namespace tests\frontend;

use tests\common\_support\LoadsFixtures;
use tests\Support\FrontendTester;

/**
 * Frontend app: home page renders and has no PHP errors.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class FrontendCest
{
    use LoadsFixtures;

    # 12062026 Users and RBAC rows are needed by every test in this class.
    public function _before(FrontendTester $I): void
    {
        $this->loadAuthFixtures($I);
    }

    # 12062026 Home page answers 200 and renders the site title.
    public function homePageWorks(FrontendTester $I): void
    {
        $I->amOnPage('/');
        $I->seeResponseCodeIs(200);
        $I->see('Zyz');
    }

    # 12062026 Unknown route must be a clean 404, not a fatal error.
    public function unknownRouteIs404(FrontendTester $I): void
    {
        $I->amOnPage('/this-route-does-not-exist-12345');
        $I->seeResponseCodeIs(404);
    }
}
