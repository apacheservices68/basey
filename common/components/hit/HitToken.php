<?php

declare(strict_types=1);

namespace common\components\hit;

/**
 * Signed pixel id: `{id36}-{exp36}-{sig}`. It carries the article id and an expiry, and nothing else, so one token can sit
 * in cached HTML and serve every visitor. The HMAC stops anyone from minting a token for another article.
 *
 * Pure PHP on purpose: the pixel endpoint uses it without booting Yii.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class HitToken
{
    private const SIG_LENGTH = 12;

    public function __construct(private readonly string $secret, private readonly int $ttl = 259200)
    {
        if ($secret === '') {
            throw new \InvalidArgumentException('HIT_SECRET is empty.');
        }
    }

    public static function fromEnv(): self
    {
        return new self((string)getenv('HIT_SECRET'), (int)(getenv('HIT_TOKEN_TTL') ?: 259200));
    }

    # 12072026 Expiry is stored in minutes to keep the id short.
    public function issue(int $articleId, ?int $now = null): string
    {
        $exp = intdiv(($now ?? time()) + $this->ttl, 60);
        $head = base_convert((string)$articleId, 10, 36) . '-' . base_convert((string)$exp, 10, 36);
        return $head . '-' . $this->sign($head);
    }

    /**
     * @return int|null article id, or null when the token is malformed, forged or expired
     */
    public function parse(string $uid, ?int $now = null): ?int
    {
        # 12082026 Limit 3: the base64url signature may itself contain '-'.
        $parts = explode('-', $uid, 3);
        if (count($parts) !== 3 || !preg_match('~^[0-9a-z]{1,13}$~', $parts[0]) || !preg_match('~^[0-9a-z]{1,13}$~', $parts[1])) {
            return null;
        }
        if (!hash_equals($this->sign($parts[0] . '-' . $parts[1]), $parts[2])) {
            return null;
        }
        if ((int)base_convert($parts[1], 36, 10) * 60 < ($now ?? time())) {
            return null;
        }
        $id = (int)base_convert($parts[0], 36, 10);
        return $id > 0 ? $id : null;
    }

    private function sign(string $head): string
    {
        $raw = hash_hmac('sha256', $head, $this->secret, true);
        return substr(rtrim(strtr(base64_encode($raw), '+/', '-_'), '='), 0, self::SIG_LENGTH);
    }
}
