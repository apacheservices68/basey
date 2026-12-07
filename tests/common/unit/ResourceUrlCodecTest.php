<?php declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\components\resource\ResourceUrlCodec;

/**
 * Articles store resource files as domain-free paths flagged alt_source_from="rs"; display puts the current domain back.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class ResourceUrlCodecTest extends Unit
{
    private const ORIGIN = 'http://storage.example.test';

    private function codec(?string $origin = self::ORIGIN): ResourceUrlCodec
    {
        return new ResourceUrlCodec($origin);
    }

    public function testCompactStripsTheDomainAndFlagsTheTag(): void
    {
        $out = $this->codec()->compact('<p><img src="http://storage.example.test/source/zyz/r/2026/12/07/a.jpg" alt="x"></p>');
        verify($out)->equals('<p><img src="/source/zyz/r/2026/12/07/a.jpg" alt="x" alt_source_from="rs"></p>');
    }

    public function testExpandRestoresTheCurrentDomainAndDropsTheFlag(): void
    {
        $stored = '<img src="/source/zyz/r/a.jpg" alt="x" alt_source_from="rs">';
        verify($this->codec()->expand($stored))->equals('<img src="http://storage.example.test/source/zyz/r/a.jpg" alt="x">');
        # 12072026 A domain change needs no data migration.
        verify($this->codec('https://cdn.new.test')->expand($stored))->equals('<img src="https://cdn.new.test/source/zyz/r/a.jpg" alt="x">');
    }

    public function testRoundTripKeepsSignedGlideUrlsIntact(): void
    {
        $html = '<img src="http://storage.example.test/cache/zyz/r/a.png?w=440&amp;s=abc123" data-resource-id="9" style="max-width:100%;">';
        $stored = $this->codec()->compact($html);
        verify($stored)->stringContainsString('src="/cache/zyz/r/a.png?w=440&amp;s=abc123"');
        verify($this->codec()->expand($stored))->equals($html);
    }

    public function testVideoAudioSourceAndDocumentLinksAreHandledToo(): void
    {
        $html = '<video controls src="http://storage.example.test/source/v.mp4"></video><audio src="http://storage.example.test/source/a.mp3"></audio>'
            . '<a href="http://storage.example.test/source/d.pdf" target="_blank">doc</a>';
        $stored = $this->codec()->compact($html);
        verify(substr_count($stored, 'alt_source_from="rs"'))->equals(3);
        verify($stored)->stringNotContainsString('storage.example.test');
        verify($this->codec()->expand($stored))->equals($html);
    }

    public function testSelfClosingSingleQuotedAndHttpsVariants(): void
    {
        $out = $this->codec()->compact("<img src='https://storage.example.test/source/a.jpg' />");
        verify($out)->equals("<img src='/source/a.jpg' alt_source_from=\"rs\" />");
    }

    public function testOtherDomainsAndPlainLinksAreNeverTouched(): void
    {
        $html = '<img src="http://other.test/source/a.jpg"><a href="http://storage.example.test.evil.test/x">x</a><a href="/local">y</a>';
        verify($this->codec()->compact($html))->equals($html);
    }

    public function testCompactIsIdempotentAndExpandIgnoresUnflaggedTags(): void
    {
        $stored = $this->codec()->compact('<img src="http://storage.example.test/source/a.jpg">');
        verify($this->codec()->compact($stored))->equals($stored);
        verify($this->codec()->expand('<img src="/local.jpg">'))->equals('<img src="/local.jpg">');
        verify($this->codec()->expand('<img src="//cdn.test/a.jpg" alt_source_from="rs">'))->equals('<img src="//cdn.test/a.jpg">');
    }

    public function testNoOriginConfiguredLeavesHtmlAlone(): void
    {
        $html = '<img src="http://storage.example.test/source/a.jpg">';
        verify((new ResourceUrlCodec(''))->compact($html))->equals($html);
        verify((new ResourceUrlCodec(''))->expand('<img src="/a.jpg" alt_source_from="rs">'))->equals('<img src="/a.jpg" alt_source_from="rs">');
        verify($this->codec()->compact(null))->equals('');
    }
}
