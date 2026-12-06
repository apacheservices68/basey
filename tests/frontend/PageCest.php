<?php declare(strict_types=1);

namespace tests\frontend;

use tests\Support\FrontendTester;

/**
 * Frontend pages are resolved by the page builder, so only error handling is asserted here.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class PageCest
{
    # 12062026 A slug that does not exist is a clean 404, not a server error.
    public function unknownPageIs404(FrontendTester $I): void
    {
        $I->amOnPage('/no-such-page-xyz.htm');
        $I->seeResponseCodeIs(404);
    }
}
