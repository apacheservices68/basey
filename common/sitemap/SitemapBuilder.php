<?php declare(strict_types=1);

namespace common\sitemap;

/**
 * Renders sitemap URLs as XML or plain text (optionally gzipped).
 * Replaces the abandoned trntv/sitemaped package.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class SitemapBuilder
{
    public const FORMAT_XML = 'xml';
    public const FORMAT_TXT = 'txt';

    private int $count = 0;

    /**
     * @param iterable<SitemapUrl> $urls
     */
    public function __construct(private readonly iterable $urls)
    {
    }

    # 12062026 Number of URLs rendered by the last build call.
    public function getCount(): int
    {
        return $this->count;
    }

    public function toXmlString(bool $gzip = false): string
    {
        $this->count = 0;
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($this->urls as $url) {
            $this->count++;
            $xml .= sprintf(
                '<url><loc>%s</loc><lastmod>%s</lastmod><changefreq>%s</changefreq></url>',
                htmlspecialchars($url->loc, ENT_XML1 | ENT_QUOTES),
                $url->lastmod->format(DATE_ATOM),
                $url->changefreq
            );
        }
        return $this->compress($xml . '</urlset>', $gzip);
    }

    public function toTxtString(bool $gzip = false): string
    {
        $this->count = 0;
        $lines = [];
        foreach ($this->urls as $url) {
            $this->count++;
            $lines[] = $url->loc;
        }
        return $this->compress(implode("\n", $lines), $gzip);
    }

    # 12062026 Gzip only when requested by the caller.
    private function compress(string $body, bool $gzip): string
    {
        return $gzip ? gzencode($body) : $body;
    }
}
