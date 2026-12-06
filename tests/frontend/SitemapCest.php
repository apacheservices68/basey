<?php declare(strict_types=1);

namespace tests\frontend;

use tests\common\_support\LoadsFixtures;
use tests\Support\FrontendTester;

/**
 * Sitemap routes (regression: the catch-all page rule used to swallow them).
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class SitemapCest
{
    use LoadsFixtures;

    public function _before(FrontendTester $I): void
    {
        $this->loadContentFixtures($I);
    }

    # 12062026 XML sitemap lists published content only.
    public function xmlSitemap(FrontendTester $I): void
    {
        $I->amOnPage('/sitemap.xml');
        $I->seeResponseCodeIs(200);
        $I->seeInSource('<urlset');
        $I->seeInSource('test-article-1');
        $I->dontSeeInSource('draft-article');
    }

    # 12062026 Text sitemap is one URL per line.
    public function textSitemap(FrontendTester $I): void
    {
        $I->amOnPage('/sitemap.txt');
        $I->seeResponseCodeIs(200);
        $I->seeInSource('test-article-2');
        $I->dontSeeInSource('<urlset');
    }
}
