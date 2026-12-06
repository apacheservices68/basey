<?php declare(strict_types=1);

namespace tests\smoke;

use tests\Support\SmokeTester;

/**
 * Real HTTP smoke test of every app through nginx (or any base URL).
 * Base URLs are overridable: SMOKE_URL_FRONTEND / _BACKEND / _API (default: docker network aliases).
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class SmokeCest
{
    # 12062026 Resolve the base URL of an app, overridable per environment.
    private function url(string $app, string $path): string
    {
        $default = [
            'frontend' => 'http://yii2-starter-kit.internal',
            'backend'  => 'http://backend.yii2-starter-kit.internal',
            'api'      => 'http://api.yii2-starter-kit.internal',
        ];
        return rtrim(getenv('SMOKE_URL_' . strtoupper($app)) ?: $default[$app], '/') . $path;
    }

    # 12062026 Frontend answers 200 with no PHP error text.
    public function frontendIsUp(SmokeTester $I): void
    {
        $I->amOnUrl($this->url('frontend', '/'));
        $I->seeResponseCodeIs(200);
        $I->dontSee('Fatal error');
        $I->dontSee('Stack trace');
    }

    # 12062026 Backend login page answers 200.
    public function backendLoginIsUp(SmokeTester $I): void
    {
        $I->amOnUrl($this->url('backend', '/sign-in/login'));
        $I->seeResponseCodeIs(200);
        $I->see('Sign In');
    }

    # 12062026 API docs answer 200.
    public function apiDocsAreUp(SmokeTester $I): void
    {
        $I->amOnUrl($this->url('api', '/site/docs'));
        $I->seeResponseCodeIs(200);
    }
}
