<?php declare(strict_types=1);

namespace tests\backend;

use tests\common\_support\LoadsFixtures;
use tests\Support\BackendTester;

/**
 * Backend app: login page, validation, bad credentials, redirect when anonymous.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class BackendCest
{
    use LoadsFixtures;

    # 12062026 Users and RBAC rows are needed by every test in this class.
    public function _before(BackendTester $I): void
    {
        $this->loadAuthFixtures($I);
    }

    # 12062026 Anonymous users are redirected to the login page.
    public function anonymousIsRedirectedToLogin(BackendTester $I): void
    {
        $I->amOnPage('/');
        $I->seeInCurrentUrl('sign-in/login');
    }

    # 12062026 Empty form shows validation errors.
    public function loginValidation(BackendTester $I): void
    {
        $I->amOnPage('/sign-in/login');
        $I->submitForm('#login-form', ['LoginForm' => ['username' => '', 'password' => '']]);
        $I->see('Username cannot be blank.');
        $I->see('Password cannot be blank.');
    }

    # 12062026 Wrong password is rejected.
    public function wrongPassword(BackendTester $I): void
    {
        $I->amOnPage('/sign-in/login');
        $I->submitForm('#login-form', ['LoginForm' => ['username' => 'webmaster', 'password' => 'wrong']]);
        $I->see('Incorrect username or password.');
    }

    # 12062026 Administrator can sign in and sees the logout link.
    public function administratorCanLogin(BackendTester $I): void
    {
        $I->amOnPage('/sign-in/login');
        $I->submitForm('#login-form', ['LoginForm' => ['username' => 'webmaster', 'password' => 'webmaster']]);
        $I->seeLink('Logout');
    }
}
