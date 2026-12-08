<?php

declare(strict_types=1);

namespace common\components\feed;

use Yii;

/**
 * Tells web-next to drop cached answers (POST /api/revalidate). Best effort: Redis is already correct and Next
 * expires by itself after REVALIDATE_SECONDS, so a failure is logged and never fails the job.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class NextRevalidator
{
    # 12082026 When Next is down, stop trying for a while so a rebuild does not wait on every job.
    private const PAUSE_SECONDS = 30;

    private int $pausedUntil = 0;

    /**
     * @param \Closure(string,string,string):int $send url, secret, json body => HTTP status
     */
    public function __construct(private readonly string $url, private readonly string $secret, private readonly ?\Closure $send = null)
    {
    }

    # 12082026 Null when not configured: the feed works without web-next.
    public static function fromEnv(): ?self
    {
        static $instance = false;
        if ($instance === false) {
            $url = (string)env('NEXT_REVALIDATE_URL');
            $secret = (string)env('NEXT_REVALIDATE_SECRET');
            $instance = $url !== '' && $secret !== '' ? new self($url, $secret) : null;
        }
        return $instance;
    }

    /**
     * @param string[] $tags
     */
    public function revalidate(array $tags): void
    {
        if (!$tags || time() < $this->pausedUntil) {
            return;
        }
        $status = ($this->send ?? $this->post(...))($this->url, $this->secret, (string)json_encode(['tags' => array_values($tags)]));
        if ($status !== 200) {
            $this->pausedUntil = time() + self::PAUSE_SECONDS;
            Yii::warning("web-next revalidate answered $status ({$this->url})", __METHOD__);
        }
    }

    private function post(string $url, string $secret, string $body): int
    {
        $curl = curl_init($url);
        curl_setopt_array($curl, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json', "x-revalidate-secret: $secret"],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 1,
            CURLOPT_TIMEOUT => 2,
        ]);
        curl_exec($curl);
        return (int)curl_getinfo($curl, CURLINFO_HTTP_CODE);
    }
}
