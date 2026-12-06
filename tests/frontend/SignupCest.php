<?php declare(strict_types=1);

namespace tests\frontend;

use common\models\User;
use tests\common\_support\LoadsFixtures;
use tests\Support\FrontendTester;

/**
 * Frontend sign up and login flows.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class SignupCest
{
    use LoadsFixtures;

    private const FORM = '#signup-form';

    public function _before(FrontendTester $I): void
    {
        $this->loadAuthFixtures($I);
    }

    private function submit(FrontendTester $I, array $data): void
    {
        $I->amOnPage('/register.htm');
        $I->submitForm(self::FORM, ['SignupForm' => $data]);
    }

    # 12062026 Form renders.
    public function signupFormRenders(FrontendTester $I): void
    {
        $I->amOnPage('/register.htm');
        $I->seeResponseCodeIs(200);
        $I->seeElement(self::FORM);
    }

    # 12062026 Empty submission reports every required field.
    public function emptyFormShowsErrors(FrontendTester $I): void
    {
        $this->submit($I, ['username' => '', 'email' => '', 'password' => '', 'password_confirm' => '']);
        $I->see('Username cannot be blank');
        $I->see('E-mail cannot be blank');
        $I->see('Password cannot be blank');
    }

    # 12062026 Password confirmation must match.
    public function passwordMismatch(FrontendTester $I): void
    {
        $this->submit($I, ['username' => 'tester', 'email' => 'tester@example.com', 'password' => 'secret123', 'password_confirm' => 'different']);
        $I->see('Confirm Password must be equal to "Password"');
        $I->dontSeeRecord(User::class, ['username' => 'tester']);
    }

    # 12062026 Existing username is rejected.
    public function duplicateUsername(FrontendTester $I): void
    {
        $this->submit($I, ['username' => 'webmaster', 'email' => 'new@example.com', 'password' => 'secret123', 'password_confirm' => 'secret123']);
        $I->see('This username has already been taken.');
    }

    # 12062026 Valid data creates the user and logs them in.
    public function successfulSignup(FrontendTester $I): void
    {
        $this->submit($I, ['username' => 'tester', 'email' => 'tester@example.com', 'password' => 'secret123', 'password_confirm' => 'secret123']);
        $I->seeRecord(User::class, ['username' => 'tester', 'email' => 'tester@example.com']);
        $I->amOnPage('/login.htm');
        $I->seeResponseCodeIs(200);
    }

    # 12062026 Cleanup rows created by the signup test.
    public function _after(FrontendTester $I): void
    {
        User::deleteAll(['username' => 'tester']);
    }
}
