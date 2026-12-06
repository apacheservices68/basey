<?php

declare(strict_types=1);

namespace common\components\app;

use common\models\App;
use Yii;

/**
 * Resolves the "domain => app slug" map used to prefix page slugs.
 *
 * Source order: `.env` (APP_CONFIG_DEFAULT) is the base and always available;
 * active rows of the `app` table override or extend it.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class AppRegistry
{
    private const CACHE_TTL = 3600;
    private const DEFAULT_ENV = 'http://yii2-starter-kit.local,defaults|http://bhd.localhost,bhd';

    # 12062026 Both schemes are emitted because detectDomain() returns the scheme of the current request.
    private const SCHEMES = ['http://', 'https://'];

    /**
     * @return array<string,string> "scheme://host" => app slug
     */
    public static function domains(bool $bypassCache = false): array
    {
        if ($bypassCache) {
            return self::build();
        }
        return Yii::$app->cache->getOrSet(self::cacheKey(), static fn (): array => self::build(), self::CACHE_TTL);
    }

    public static function flush(): void
    {
        Yii::$app->cache->delete(self::cacheKey());
    }

    /**
     * Strip scheme, port, path and case so "HTTPS://News.Foo.com:8080/" becomes "news.foo.com".
     */
    public static function normalizeHost(string $domain): string
    {
        $domain = trim($domain);
        if ($domain === '') {
            return '';
        }
        $host = parse_url(str_contains($domain, '//') ? $domain : '//' . $domain, PHP_URL_HOST);
        return strtolower((string)($host ?: ''));
    }

    private static function build(): array
    {
        # 12062026 DB wins over .env for the same key, but a DB failure must never break the site.
        return array_merge(self::fromEnv(), self::fromDb());
    }

    private static function fromEnv(): array
    {
        $map = [];
        foreach (explode('|', (string)env('APP_CONFIG_DEFAULT', self::DEFAULT_ENV)) as $pair) {
            $parts = explode(',', $pair);
            if (count($parts) >= 2 && trim($parts[0]) !== '') {
                $map[trim($parts[0])] = trim($parts[1]);
            }
        }
        return $map;
    }

    private static function fromDb(): array
    {
        try {
            $rows = App::find()
                ->select(['domain', 'slug'])
                ->where(['status' => App::STATUS_ACTIVE])
                ->andWhere(['not', ['domain' => null]])
                ->asArray()
                ->all();
        } catch (\Throwable $e) {
            Yii::warning('AppRegistry: DB unavailable, using .env only. ' . $e->getMessage(), __METHOD__);
            return [];
        }

        $map = [];
        foreach ($rows as $row) {
            $host = self::normalizeHost((string)$row['domain']);
            if ($host === '' || (string)$row['slug'] === '') {
                continue;
            }
            foreach (self::SCHEMES as $scheme) {
                $map[$scheme . $host] = (string)$row['slug'];
            }
        }
        return $map;
    }

    private static function cacheKey(): string
    {
        # 12062026 Same key the old loadConfig() used, so existing flush habits keep working.
        return env('APP_SECRET') . '::app';
    }
}
