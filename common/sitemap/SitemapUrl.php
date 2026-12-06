<?php declare(strict_types=1);

namespace common\sitemap;

/**
 * Immutable value object for a single sitemap entry.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class SitemapUrl
{
    public const CHANGEFREQ_WEEKLY  = 'weekly';
    public const CHANGEFREQ_MONTHLY = 'monthly';

    # 12062026 Constructor promotion keeps the value object short.
    public function __construct(
        public readonly string $loc,
        public readonly \DateTimeInterface $lastmod,
        public readonly string $changefreq = self::CHANGEFREQ_WEEKLY,
    ) {
    }
}
