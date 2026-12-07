<?php

declare(strict_types=1);

namespace common\components\hit;

/**
 * Handles `GET /image.gif?uid=...`. The answer is ALWAYS the same 1x1 gif, so a spammer cannot tell whether a hit counted.
 * Only a valid token plus a browser-like image request is published; the visitor is reduced to a hash (no raw IP is stored).
 *
 * @author Banh Vinh
 */
final class HitEndpoint
{
    public const GIF = 'R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';

    public function __construct(
        private readonly HitToken $token,
        private readonly HitGuard $guard,
        private readonly HitSink $sink,
        private readonly bool $trustProxy = false,
    ) {
    }

    public static function gif(): string
    {
        return (string)base64_decode(self::GIF);
    }

    # 12072026 Called after the gif was sent to the browser, so counting never delays the page.
    public function count(array $server, array $query): bool
    {
        if (($server['REQUEST_METHOD'] ?? 'GET') !== 'GET' || !is_string($query['uid'] ?? null)) {
            return false;
        }
        $articleId = $this->token->parse($query['uid']);
        if ($articleId === null || !$this->guard->looksLikeBrowserImage($server)) {
            return false;
        }
        $this->sink->publish(json_encode(['a' => $articleId, 'v' => $this->visitor($server), 't' => time()], JSON_THROW_ON_ERROR));
        return true;
    }

    # 12072026 Same person + same article => same hash; the worker uses it for the 30-minute dedupe.
    private function visitor(array $server): string
    {
        $ip = (string)($server['REMOTE_ADDR'] ?? '');
        if ($this->trustProxy && !empty($server['HTTP_X_FORWARDED_FOR'])) {
            $ip = trim(explode(',', (string)$server['HTTP_X_FORWARDED_FOR'])[0]);
        }
        return substr(sha1($ip . '|' . ($server['HTTP_USER_AGENT'] ?? '') . '|' . ($server['HTTP_ACCEPT_LANGUAGE'] ?? '')), 0, 20);
    }
}
