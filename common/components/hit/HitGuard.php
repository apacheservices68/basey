<?php

declare(strict_types=1);

namespace common\components\hit;

/**
 * Heuristic "is this a browser loading an <img>?" check on the pixel request. It only filters careless spam (curl, scripts,
 * address-bar visits); a determined client can fake headers, so the Redis 30-minute dedupe and nginx limit_req still apply.
 *
 * @author Banh Vinh
 */
final class HitGuard
{
    private const BOT = '~bot|crawl|spider|slurp|curl|wget|python|java/|go-http|okhttp|libwww|httpclient|scrapy|headless|preview|facebookexternalhit|monitor~i';

    /**
     * @param string[] $allowedHosts hosts (or parent domains) allowed in Referer, e.g. ["yii2-starter-kit.localhost"]
     */
    public function __construct(private readonly array $allowedHosts = [])
    {
    }

    /**
     * @param array<string,mixed> $server $_SERVER
     */
    public function looksLikeBrowserImage(array $server): bool
    {
        $ua = (string)($server['HTTP_USER_AGENT'] ?? '');
        if ($ua === '' || preg_match(self::BOT, $ua)) {
            return false;
        }
        $referer = (string)($server['HTTP_REFERER'] ?? '');
        $dest = (string)($server['HTTP_SEC_FETCH_DEST'] ?? '');
        if ($dest !== '') {
            # 12072026 Opening the URL in the address bar sends "document", not "image".
            return $dest === 'image' && $this->refererAllowed($referer);
        }
        # 12072026 Older browsers have no Sec-Fetch-*; they still ask for images with an image Accept header (curl sends */*).
        return str_contains((string)($server['HTTP_ACCEPT'] ?? ''), 'image/') && $this->refererAllowed($referer);
    }

    private function refererAllowed(string $referer): bool
    {
        # 12072026 Referrer-Policy can legitimately remove the header, so an empty one passes.
        if ($referer === '' || $this->allowedHosts === []) {
            return true;
        }
        $host = (string)parse_url($referer, PHP_URL_HOST);
        foreach ($this->allowedHosts as $allowed) {
            if ($host === $allowed || str_ends_with($host, '.' . $allowed)) {
                return true;
            }
        }
        return false;
    }
}
