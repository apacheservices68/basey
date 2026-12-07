<?php

declare(strict_types=1);

namespace common\components\app;

use common\models\App;
use Yii;

/**
 * Resolves the "domain => app slug" map used to prefix page slugs.
 *
 * # 12062026 Reading never touches MySQL: domains() returns the cache file, and when that is missing the `.env`
 * map (APP_CONFIG_DEFAULT). Only rebuild()/build() read the `app` table; they run in the backend after an App
 * is saved and in the feed worker after every job, and write the cache file with no expiry.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class AppRegistry
{
    private const DEFAULT_ENV = 'http://yii2-starter-kit.local,defaults|http://bhd.localhost,bhd';

    # 12062026 Both schemes are emitted because detectDomain() returns the scheme of the current request.
    private const SCHEMES = ['http://', 'https://'];

    /**
     * Read-only: the cache file, or the `.env` map when there is none. Never queries MySQL.
     *
     * @return array<string,string> "scheme://host" => app slug
     */
    public static function domains(): array
    {
        $cached = self::cache()->get(self::cacheKey());
        return is_array($cached) ? $cached : self::fromEnv();
    }

    /**
     * App slug that owns a host (scheme, port and case are ignored), or null. Same read-only rules as domains().
     */
    public static function slugFor(string $hostInfo): ?string
    {
        $host = self::normalizeHost($hostInfo);
        foreach (self::domains() as $domain => $slug) {
            if ($host !== '' && self::normalizeHost((string)$domain) === $host) {
                return (string)$slug;
            }
        }
        return null;
    }

    /**
     * Rebuild the cache file from `.env` + the `app` table. A failed DB read keeps the previous cache untouched.
     *
     * @return array<string,string>
     */
    public static function rebuild(): array
    {
        try {
            $map = self::build();
        } catch (\Throwable $e) {
            Yii::warning('AppRegistry: rebuild skipped, DB unavailable. ' . $e->getMessage(), __METHOD__);
            return self::domains();
        }
        # 12062026 Duration 0 = never expires; the file only changes when something rebuilds it.
        self::cache()->set(self::cacheKey(), $map, 0);
        return $map;
    }

    public static function flush(): void
    {
        self::cache()->delete(self::cacheKey());
    }

    /**
     * Fresh map from `.env` + the `app` table, nothing is cached. The only method that reads MySQL; throws when the DB fails.
     *
     * @return array<string,string>
     */
    public static function build(): array
    {
        # 12062026 DB wins over .env for the same key.
        return array_merge(self::fromEnv(), self::fromDb());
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

    public static function fromEnv(): array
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
        $rows = App::find()
            ->select(['domain', 'slug'])
            ->where(['status' => App::STATUS_ACTIVE])
            ->andWhere(['not', ['domain' => null]])
            ->asArray()
            ->all();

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

    # 12062026 `fileCache` exists in every app (web, console, worker) with the same path, unlike `cache` which differs per app.
    private static function cache(): \yii\caching\CacheInterface
    {
        return Yii::$app->get('fileCache');
    }

    private static function cacheKey(): string
    {
        # 12062026 Same key the old loadConfig() used, so existing flush habits keep working.
        return env('APP_SECRET') . '::app';
    }
}
