<?php

declare(strict_types=1);

namespace common\components\feed;

use Yii;

/**
 * Which data provider a layout reads its content from.
 *
 * # 12062026 Order: Key-Value Storage `layout.<id>.data_provider` (add the key in backend Key-Value Storage),
 * # then .env `LAYOUT_<ID>_DATA_PROVIDER`, else MySQL (`db`). Unknown values count as not set. DATA_DRIVER only
 * # drives the legacy global `dbHelper`, never this.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class LayoutProvider
{
    public const DB = 'db';
    public const REDIS = 'redis';
    public const S3 = 's3';
    public const ELASTICSEARCH = 'elasticsearch';
    public const PROVIDERS = [self::DB, self::REDIS, self::S3, self::ELASTICSEARCH];

    # 12062026 Layouts that read their content through ArticleSource and therefore honor the setting.
    # Legacy layouts (ttc, news...) use the global dbHelper and are not listed here.
    public const SUPPORTED_LAYOUTS = ['family'];

    public static function keyFor(string $layout): string
    {
        return "layout.$layout.data_provider";
    }

    public static function driverFor(string $layout): string
    {
        # 12062026 A value that is not a known provider counts as not set, so the next source gets its chance.
        foreach ([self::fromKeyStorage($layout), (string)env('LAYOUT_' . strtoupper($layout) . '_DATA_PROVIDER', '')] as $value) {
            if (in_array($value, self::PROVIDERS, true)) {
                return $value;
            }
        }
        return self::DB;
    }

    /**
     * @return array<string,string> value => label, for the backend dropdown
     */
    public static function options(): array
    {
        return [self::DB => 'MySQL (db)', self::REDIS => 'Redis', self::S3 => 'S3', self::ELASTICSEARCH => 'Elasticsearch'];
    }

    private static function fromKeyStorage(string $layout): string
    {
        # 12062026 No try/catch: if the setting cannot be read (Redis down) the page must fail to 404, not silently use MySQL.
        return (string)Yii::$app->keyStorage->get(self::keyFor($layout), '');
    }
}
