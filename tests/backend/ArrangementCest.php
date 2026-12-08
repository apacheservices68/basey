<?php declare(strict_types=1);

namespace tests\backend;

use tests\common\_support\LoadsFixtures;
use tests\Support\BackendTester;

/**
 * "Xếp trang" screen: entry in the sidebar, the page itself and refusal of bad requests.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class ArrangementCest
{
    use LoadsFixtures;

    public function _before(BackendTester $I): void
    {
        $this->loadAuthFixtures($I);
        $I->amLoggedInAs(1);
    }

    public function screenOpensFromTheSidebar(BackendTester $I): void
    {
        $I->amOnPage('/pb/arrangement/index');
        $I->seeResponseCodeIs(200);
        $I->see('Xếp trang');
        $I->seeElement('#arrangement');
        $I->seeElement('.sidebar-menu a[href*="/pb/arrangement/index"]');
    }

    public function unknownPageIs404(BackendTester $I): void
    {
        $I->amOnPage('/pb/arrangement/page?id=999999999');
        $I->seeResponseCodeIs(404);
    }

    public function saveByGetIsRefused(BackendTester $I): void
    {
        $I->amOnPage('/pb/arrangement/save');
        $I->seeResponseCodeIs(405);
    }
}
