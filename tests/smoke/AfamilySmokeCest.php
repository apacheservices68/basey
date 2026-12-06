<?php declare(strict_types=1);

namespace tests\smoke;

use tests\Support\SmokeTester;

/**
 * Real HTTP smoke test of the afamily site. Needs the demo data: `php console/yii family/seed`.
 * Default base url is the docker-network name of the site (override with SMOKE_URL_AFAMILY);
 * PhpBrowser connects to the Host it is given, so a Host header trick cannot be used.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class AfamilySmokeCest
{
    private const CATEGORIES = ['giao-duc', 'lam-dep', 'am-thuc', 'suc-khoe', 'gia-dinh', 'giai-tri', 'du-lich'];

    private function url(string $path, string $base = ''): string
    {
        $base = $base ?: (getenv('SMOKE_URL_AFAMILY') ?: 'http://afamily.yii2-starter-kit.internal');
        return rtrim($base, '/') . $path;
    }

    # 12062026 Page builder home: brand, menu, hero and a ranked sidebar from MySQL.
    public function homeRendersAllRegions(SmokeTester $I): void
    {
        $I->amOnUrl($this->url('/home.htm'));
        $I->seeResponseCodeIs(200);
        $I->see('Nhà Mình');
        $I->seeElement('.fm-nav');
        $I->seeElement('.fm-hero');
        $I->seeElement('.fm-ranked');
        $I->seeElement('.fm-footer');
        $I->dontSee('Fatal error');
        $I->dontSee('Stack trace');
    }

    # 12062026 "/" is opt-in per app and must show the same page as /home.htm.
    public function rootShowsTheHomePage(SmokeTester $I): void
    {
        $I->amOnUrl($this->url('/'));
        $I->seeResponseCodeIs(200);
        $I->seeElement('.fm-hero');
    }

    public function everyCategoryPageRenders(SmokeTester $I): void
    {
        foreach (self::CATEGORIES as $slug) {
            $I->amOnUrl($this->url("/$slug.htm"));
            $I->seeResponseCodeIs(200);
            $I->seeElement('.fm-card');
            $I->seeElement('.fm-box-title');
        }
    }

    # 12062026 30 articles per category and 10 per page: page 3 is the last full one, page 4 is empty.
    public function categoryPagination(SmokeTester $I): void
    {
        $I->amOnUrl($this->url('/giao-duc.htm?page=3'));
        $I->seeResponseCodeIs(200);
        $I->seeElement('.fm-card');
        $I->seeElement('.pagination');
    }

    public function articlePageRendersFromACategoryLink(SmokeTester $I): void
    {
        $I->amOnUrl($this->url('/lam-dep.htm'));
        $href = $I->grabAttributeFrom('.fm-card h3 a', 'href');
        $I->assertStringStartsWith('/article/', $href);
        $I->amOnUrl($this->url($href));
        $I->seeResponseCodeIs(200);
        $I->seeElement('.fm-article h1');
        $I->seeElement('.fm-body-text');
    }

    public function missingArticleIs404(SmokeTester $I): void
    {
        # 12062026 Guard against passing only because everything is 404 (wrong Host): the home page must work first.
        $I->amOnUrl($this->url('/home.htm'));
        $I->seeResponseCodeIs(200);
        $I->amOnUrl($this->url('/article/khong-co-bai-nay.htm'));
        $I->seeResponseCodeIs(404);
    }

    public function missingPageIs404(SmokeTester $I): void
    {
        $I->amOnUrl($this->url('/home.htm'));
        $I->seeResponseCodeIs(200);
        $I->amOnUrl($this->url('/khong-co-trang.htm'));
        $I->seeResponseCodeIs(404);
    }

    # 12062026 Other apps must keep their own root page.
    public function otherDomainsAreUnchanged(SmokeTester $I): void
    {
        $I->amOnUrl($this->url('/', getenv('SMOKE_URL_FRONTEND') ?: 'http://yii2-starter-kit.internal'));
        $I->seeResponseCodeIs(200);
        $I->dontSeeElement('.fm-hero');
    }

    # 12062026 Source comments must never show up as text (the "# 12062026 ..." line seen at the top of the page).
    public function pagesDoNotPrintSourceComments(SmokeTester $I): void
    {
        foreach (['/home.htm', '/am-thuc.htm?page=2&per-page=10'] as $path) {
            $I->amOnUrl($this->url($path));
            $I->seeResponseCodeIs(200);
            $I->dontSee('12062026');
        }
    }

    public function faviconIsDeclaredAndServed(SmokeTester $I): void
    {
        $I->amOnUrl($this->url('/home.htm'));
        $I->seeElement('link[rel="icon"][type="image/svg+xml"]');
        $I->seeElement('link[rel="icon"][sizes="32x32"]');
        $I->seeElement('link[rel="apple-touch-icon"]');
        foreach (['link[type="image/svg+xml"]', 'link[sizes="32x32"]', 'link[rel="apple-touch-icon"]'] as $selector) {
            $href = $I->grabAttributeFrom($selector, 'href');
            $I->amOnUrl($this->url($href));
            $I->seeResponseCodeIs(200);
            $I->amOnUrl($this->url('/home.htm'));
        }
    }
}
