<?php

declare(strict_types=1);

namespace common\components\feed;

/**
 * Two tiny files the error path can read with no MySQL and no Redis: the 404 page HTML and the debug flag.
 *
 * # 12062026 Written by the feed worker when the "404 page" page-builder page or the `frontend.debug` key changes.
 * # 12062026 Read by SwitchableErrorHandler, which must work while every data provider is down.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class StaticMirror
{
    # 12072026 One 404 file per app (`404-{app}.html`), so every site shows its own 404 page.
    public const DEBUG = 'debug.flag';

    public static function dir(): string
    {
        return rtrim((string)(env('FEED_MIRROR_DIR') ?: dirname(__DIR__, 3) . '/storage/feed'), '/');
    }

    public static function write(string $name, string $content): void
    {
        $dir = self::dir();
        is_dir($dir) || mkdir($dir, 0775, true);
        # 12062026 Rename is atomic, so a request never reads a half-written page.
        $tmp = $dir . '/.' . $name . '.' . getmypid();
        file_put_contents($tmp, $content);
        rename($tmp, $dir . '/' . $name);
    }

    public static function forget(string $name): void
    {
        @unlink(self::dir() . '/' . $name);
    }

    public static function read(string $name): ?string
    {
        $file = self::dir() . '/' . $name;
        $content = is_file($file) ? @file_get_contents($file) : false;
        return $content === false ? null : $content;
    }

    public static function notFoundFile(string $app): string
    {
        return '404-' . preg_replace('/[^A-Za-z0-9_]/', '', $app) . '.html';
    }

    /**
     * Delete every 404 file (also the old shared `404.html`) that is not in $keep.
     *
     * @param string[] $keep file names to leave alone
     */
    public static function forgetNotFoundExcept(array $keep): void
    {
        foreach (glob(self::dir() . '/404*.html') ?: [] as $file) {
            in_array(basename($file), $keep, true) || @unlink($file);
        }
    }

    public static function debugOn(): bool
    {
        return trim((string)self::read(self::DEBUG)) === '1';
    }
}
