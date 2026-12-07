<?php

declare(strict_types=1);

namespace backend\modules\resource\config;

use Yii;

/**
 * Settings of the resource tool. Everything tunable comes from `.env`; the defaults are safe for the docker setup.
 *
 *   RESOURCE_ALLOWED_EXT   comma list that narrows the built-in extensions (default: all of them)
 *   RESOURCE_MAX_MB_IMAGE | _VIDEO | _AUDIO | _DOCUMENT   per-category limit in MB
 *
 * # 12072026 Replaces the hard-coded Constant class inherited from the old CMS (no more ttnew/ttct/tvo aliases).
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class ResourceConfig
{
    public const RAW_DIR = 'r';
    public const SIZES = [1280, 626, 440, 146];
    public const PER_PAGE = 24;

    public const CATEGORY_IMAGE = 'image';
    public const CATEGORY_VIDEO = 'video';
    public const CATEGORY_AUDIO = 'audio';
    public const CATEGORY_DOCUMENT = 'document';

    # 12072026 extension => [category, accepted content types]. The content type is detected from the bytes, never taken from the browser.
    private const TYPES = [
        'jpg' => [self::CATEGORY_IMAGE, ['image/jpeg']],
        'jpeg' => [self::CATEGORY_IMAGE, ['image/jpeg']],
        'png' => [self::CATEGORY_IMAGE, ['image/png']],
        'gif' => [self::CATEGORY_IMAGE, ['image/gif']],
        'webp' => [self::CATEGORY_IMAGE, ['image/webp']],
        # 12072026 Only formats every browser can play; flv/wmv/avi/mts/mpg/3gp are gone.
        'mp4' => [self::CATEGORY_VIDEO, ['video/mp4']],
        'webm' => [self::CATEGORY_VIDEO, ['video/webm']],
        'mp3' => [self::CATEGORY_AUDIO, ['audio/mpeg']],
        'wav' => [self::CATEGORY_AUDIO, ['audio/x-wav', 'audio/wav', 'audio/vnd.wave']],
        'aac' => [self::CATEGORY_AUDIO, ['audio/aac', 'audio/x-hx-aac-adts']],
        'm4a' => [self::CATEGORY_AUDIO, ['audio/mp4', 'audio/x-m4a', 'video/mp4']],
        'pdf' => [self::CATEGORY_DOCUMENT, ['application/pdf']],
        'doc' => [self::CATEGORY_DOCUMENT, ['application/msword', 'application/vnd.ms-office', 'application/CDFV2', 'application/x-ole-storage']],
        'xls' => [self::CATEGORY_DOCUMENT, ['application/vnd.ms-excel', 'application/vnd.ms-office', 'application/CDFV2', 'application/x-ole-storage']],
        # 12072026 docx/xlsx are zip containers; libmagic reports either the office type or plain zip.
        'docx' => [self::CATEGORY_DOCUMENT, ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip']],
        'xlsx' => [self::CATEGORY_DOCUMENT, ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip']],
    ];

    private const DEFAULT_MAX_MB = [
        self::CATEGORY_IMAGE => 10,
        self::CATEGORY_VIDEO => 60,
        self::CATEGORY_AUDIO => 30,
        self::CATEGORY_DOCUMENT => 20,
    ];

    /**
     * @return array<string,array{0:string,1:array<int,string>}> extension => [category, mime types]
     */
    public static function types(): array
    {
        $only = array_filter(array_map('trim', explode(',', strtolower((string)env('RESOURCE_ALLOWED_EXT', '')))));
        return $only === [] ? self::TYPES : array_intersect_key(self::TYPES, array_flip($only));
    }

    /**
     * @return array<int,string>
     */
    public static function extensions(?string $category = null): array
    {
        $all = self::types();
        return array_keys($category === null ? $all : array_filter($all, static fn (array $t): bool => $t[0] === $category));
    }

    public static function maxBytes(string $category): int
    {
        $mb = (int)env('RESOURCE_MAX_MB_' . strtoupper($category), self::DEFAULT_MAX_MB[$category] ?? 10);
        # 12072026 Never promise more than PHP accepts, or the upload would fail with an unreadable error.
        return min($mb * 1048576, self::phpLimit());
    }

    /**
     * @return array<string,int> category => bytes, for the upload UI
     */
    public static function limits(): array
    {
        return array_combine(array_keys(self::DEFAULT_MAX_MB), array_map([self::class, 'maxBytes'], array_keys(self::DEFAULT_MAX_MB)));
    }

    public static function phpLimit(): int
    {
        $limits = array_filter([self::toBytes((string)ini_get('upload_max_filesize')), self::toBytes((string)ini_get('post_max_size'))]);
        return $limits === [] ? PHP_INT_MAX : min($limits);
    }

    # 12072026 Absolute folder that holds the original files.
    public static function rawFolder(): string
    {
        return Yii::getAlias('@storage') . '/' . self::mount() . '/' . self::RAW_DIR;
    }

    # 12072026 Public URL prefix of the original files, without trailing slash.
    public static function rawUrl(): string
    {
        $mount = preg_replace('#^web/#', '', self::mount());
        return rtrim((string)env('RESOURCE_URL'), '/') . '/' . trim((string)$mount, '/') . '/' . self::RAW_DIR;
    }

    # 12072026 Path of a file relative to the glide source root (`storage/web/source`).
    public static function glidePath(string $relative): string
    {
        return trim((string)env('RESOURCE_ALIAS'), '/') . '/' . self::RAW_DIR . '/' . ltrim($relative, '/');
    }

    private static function mount(): string
    {
        return trim((string)env('RESOURCE_SUFFIX'), '/') . '/' . trim((string)env('RESOURCE_ALIAS'), '/');
    }

    private static function toBytes(string $value): int
    {
        $value = trim($value);
        $number = (int)$value;
        return match (strtolower(substr($value, -1))) {
            'g' => $number * 1073741824,
            'm' => $number * 1048576,
            'k' => $number * 1024,
            default => $number,
        };
    }
}
