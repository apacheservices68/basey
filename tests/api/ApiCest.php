<?php declare(strict_types=1);

namespace tests\api;

use tests\common\_support\LoadsFixtures;
use tests\Support\ApiTester;

/**
 * API app: docs page is reachable; protected endpoints require the API key.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class ApiCest
{
    use LoadsFixtures;

    # 12062026 Users and RBAC rows are needed by every test in this class.
    public function _before(ApiTester $I): void
    {
        $this->loadAuthFixtures($I);
    }

    # 12062026 Public docs page renders.
    public function docsPageWorks(ApiTester $I): void
    {
        $I->amOnPage('/site/docs');
        $I->seeResponseCodeIs(200);
    }

    # 12062026 Protected endpoint without a key is refused.
    public function userEndpointRequiresKey(ApiTester $I): void
    {
        $I->amOnPage('/v1/user');
        $I->seeResponseCodeIs(401);
    }
}
