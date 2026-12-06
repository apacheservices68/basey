<?php
/**
 * Application configuration shared by all applications and test types
 */
$config = [
    'components' => [
        'db' => [
            'dsn' => env('TEST_DB_DSN'),
            'username' => env('TEST_DB_USERNAME'),
            'password' => env('TEST_DB_PASSWORD')
        ],
        'mailer' => [
            'useFileTransport' => true,
        ],
        'urlManager' => [
            'showScriptName' => true,
        ],
        'cache' => [
            'class' => \yii\redis\Cache::class,
            # 12062026 yii2-redis 2.x needs a connection id or a config with a class; reuse the redis component.
            'redis' => 'redis',
            # 12062026 cachePath only belongs to FileCache; drop it after merging with the app config.
            'cachePath' => new \yii\helpers\UnsetArrayValue(),
        ],
        'redis' => [
            'class' => \yii\redis\Connection::class,
            'hostname' => env('REDIS_HOST'),
            'port' => env('REDIS_PORT'),
            'database' => env('REDIS_DB'),
        ],
    ],
];
return $config;