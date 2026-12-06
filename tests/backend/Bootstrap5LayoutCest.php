<?php declare(strict_types=1);

namespace tests\backend;

use tests\common\_support\LoadsFixtures;
use tests\Support\BackendTester;

/**
 * The backend runs on AdminLTE 4 + Bootstrap 5: layout markup, assets and every sidebar screen.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class Bootstrap5LayoutCest
{
    use LoadsFixtures;

    # 12062026 Screens linked from the sidebar (create-only routes are covered by their own Cests).
    private const SCREENS = [
        '/timeline-event/index', '/user/index', '/user/create', '/content/page/index', '/content/page/create',
        '/content/article/index', '/content/article/create', '/content/category/index', '/content/term/index',
        '/content/term/create', '/content/taxonomy/index', '/widget/text/index', '/widget/menu/index',
        '/widget/carousel/index', '/pb/page/index', '/pb/page/create', '/pb/block/index', '/pb/block/create',
        '/pb/app/index', '/rbac/rbac-auth-assignment/index', '/rbac/rbac-auth-item/index',
        '/rbac/rbac-auth-item-child/index', '/rbac/rbac-auth-rule/index', '/file/storage/index',
        '/file/manager/index', '/system/key-storage/index', '/system/cache/index', '/system/information/index',
        '/system/log/index', '/system/settings/index', '/sign-in/profile', '/sign-in/account',
    ];

    public function _before(BackendTester $I): void
    {
        $this->loadAuthFixtures($I);
        $I->amLoggedInAs(1);
    }

    public function layoutUsesAdminLte4Markup(BackendTester $I): void
    {
        $I->amOnPage('/timeline-event/index');
        $I->seeResponseCodeIs(200);
        $I->seeElement('.app-wrapper > nav.app-header');
        $I->seeElement('aside.app-sidebar .sidebar-wrapper ul.sidebar-menu[data-lte-toggle="treeview"]');
        $I->seeElement('main.app-main .app-content');
        $I->seeElement('footer.app-footer');
        $I->seeElement('a[data-lte-toggle="sidebar"]');
        $I->seeElement('a[data-bs-toggle="dropdown"]');
    }

    public function noBootstrap4LeftoversInLayout(BackendTester $I): void
    {
        $I->amOnPage('/timeline-event/index');
        $I->dontSeeElement('.main-sidebar');
        $I->dontSeeElement('.content-wrapper');
        $I->dontSeeElement('[data-toggle="dropdown"]');
        $I->dontSeeElement('[data-widget]');
        $I->dontSeeElement('.badge-success');
    }

    public function sidebarTreeHasArrowsAndHeaders(BackendTester $I): void
    {
        $I->amOnPage('/pb/page/index');
        $I->seeElement('.sidebar-menu li.nav-header');
        $I->seeElement('.sidebar-menu li.menu-open > ul.nav-treeview');
        $I->seeElement('.sidebar-menu .nav-arrow');
    }

    public function settingsPageRendersForm(BackendTester $I): void
    {
        $I->amOnPage('/system/settings/index');
        $I->seeResponseCodeIs(200);
        $I->seeElement('input[type="checkbox"][name*="adminlte"]');
        $I->seeElement('a[href*="/system/settings/index"].nav-link');
    }

    public function everySidebarScreenOpens(BackendTester $I): void
    {
        foreach (self::SCREENS as $url) {
            $I->amOnPage($url);
            $I->seeResponseCodeIs(200);
            $I->seeElement('main.app-main');
            # 12062026 data-toggle="on|off" belongs to the bootstrap-toggle plugin, only Bootstrap's own values are banned.
            $I->dontSeeElement('[data-toggle="dropdown"], [data-toggle="modal"], [data-toggle="collapse"], [data-toggle="tab"], [data-toggle="tooltip"]');
        }
    }
}
