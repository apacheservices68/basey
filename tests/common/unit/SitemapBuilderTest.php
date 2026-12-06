<?php declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\sitemap\SitemapBuilder;
use common\sitemap\SitemapUrl;

/**
 * Covers the SitemapBuilder that replaced the abandoned trntv/sitemaped.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class SitemapBuilderTest extends Unit
{
    private function urls(): array
    {
        return [
            new SitemapUrl('http://a.test/x?a=1&b=2', new \DateTimeImmutable('2026-12-06'), SitemapUrl::CHANGEFREQ_MONTHLY),
            new SitemapUrl('http://a.test/y', new \DateTimeImmutable('2026-12-07')),
        ];
    }

    # 12062026 XML output must be well-formed and escape ampersands.
    public function testXmlIsWellFormedAndEscaped(): void
    {
        $builder = new SitemapBuilder($this->urls());
        $xml = $builder->toXmlString();

        $doc = new \DOMDocument();
        $this->assertTrue($doc->loadXML($xml));
        $this->assertStringContainsString('a=1&amp;b=2', $xml);
        $this->assertSame(2, $builder->getCount());
        $this->assertSame(2, $doc->getElementsByTagName('url')->length);
    }

    # 12062026 Plain text output is one URL per line.
    public function testTextOutput(): void
    {
        $builder = new SitemapBuilder($this->urls());
        $this->assertSame("http://a.test/x?a=1&b=2\nhttp://a.test/y", $builder->toTxtString());
    }

    # 12062026 Gzip output must decode back to the original body.
    public function testGzip(): void
    {
        $builder = new SitemapBuilder($this->urls());
        $plain = $builder->toTxtString();
        $this->assertSame($plain, gzdecode($builder->toTxtString(true)));
    }
}
