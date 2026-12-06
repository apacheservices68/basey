<?php declare(strict_types=1);

namespace tests\backend;

use common\models\App;
use PHPUnit\Framework\Assert;
use tests\common\_support\LoadsFixtures;
use tests\Support\BackendTester;

/**
 * Backend CRUD of apps (domain => slug) and the Page builder sidebar group.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class AppCrudCest
{
    use LoadsFixtures;

    public function _before(BackendTester $I): void
    {
        $this->loadAuthFixtures($I);
        $I->amLoggedInAs(1);
    }

    public function _after(BackendTester $I): void
    {
        App::deleteAll(['slug' => 'tcrud']);
    }

    # 12062026 The list shows the seeded apps and the create form on top.
    public function listShowsAppsAndCreateForm(BackendTester $I): void
    {
        $I->amOnPage('/pb/app/index');
        $I->seeResponseCodeIs(200);
        $I->see('Apps (domains)');
        $I->seeElement('input[name="App[domain]"]');
        $I->see('bhd.localhost');
    }

    # 12062026 Domain typed with scheme/port/case is stored as a bare lower-case host.
    public function createNormalizesTheDomain(BackendTester $I): void
    {
        $I->amOnPage('/pb/app/index');
        $I->submitForm('form', ['App' => ['name' => 'Crud', 'slug' => 'tcrud', 'domain' => 'HTTPS://Crud.Test:8080/x', 'status' => 1]]);
        Assert::assertTrue(App::find()->where(['slug' => 'tcrud', 'domain' => 'crud.test', 'status' => 1])->exists());
    }

    # 12062026 A dash in the slug would break "{app}-{type}" page slugs.
    public function invalidSlugIsRejected(BackendTester $I): void
    {
        $I->amOnPage('/pb/app/index');
        $I->submitForm('form', ['App' => ['name' => 'Crud', 'slug' => 'bad-slug', 'domain' => 'bad.test', 'status' => 1]]);
        Assert::assertFalse(App::find()->where(['domain' => 'bad.test'])->exists());
    }

    public function updateAndDelete(BackendTester $I): void
    {
        $app = new App(['name' => 'Crud', 'slug' => 'tcrud', 'domain' => 'crud-upd.test', 'status' => 1]);
        $app->save();

        $I->amOnPage('/pb/app/update?id=' . $app->id);
        $I->seeResponseCodeIs(200);
        $I->submitForm('form', ['App' => ['name' => 'Crud 2', 'slug' => 'tcrud', 'domain' => 'crud-upd.test', 'status' => 0]]);
        Assert::assertTrue(App::find()->where(['id' => $app->id, 'name' => 'Crud 2', 'status' => 0])->exists());

        $I->sendAjaxPostRequest('/pb/app/delete?id=' . $app->id);
        Assert::assertFalse(App::find()->where(['id' => $app->id])->exists());
    }

    # 12062026 Delete must be POST only.
    public function deleteByGetIsRefused(BackendTester $I): void
    {
        $app = new App(['name' => 'Crud', 'slug' => 'tcrud', 'domain' => 'crud-get.test', 'status' => 1]);
        $app->save();
        $I->amOnPage('/pb/app/delete?id=' . $app->id);
        $I->seeResponseCodeIs(405);
        Assert::assertTrue(App::find()->where(['id' => $app->id])->exists());
    }

    public function sidebarHasPageBuilderGroup(BackendTester $I): void
    {
        $I->amOnPage('/pb/page/index');
        $I->seeResponseCodeIs(200);
        $I->see('Page builder');
        # 12062026 Assert on the target: the label is wrapped by the icon markup of the menu widget.
        foreach (['page', 'block', 'app'] as $controller) {
            $I->seeElement('.sidebar-menu a[href*="/pb/' . $controller . '/index"]');
        }
    }

    public function unknownAppReturns404(BackendTester $I): void
    {
        $I->amOnPage('/pb/app/update?id=999999');
        $I->seeResponseCodeIs(404);
    }
}
