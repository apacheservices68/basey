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
        # 12062026 Tests must not overwrite the dev domain map cache file.
        'fileCache' => ['class' => \yii\caching\FileCache::class, 'cachePath' => sys_get_temp_dir() . '/zyztest-filecache'],
        'redis' => [
            'class' => \yii\redis\Connection::class,
            'hostname' => env('REDIS_HOST'),
            'port' => env('REDIS_PORT'),
            'database' => env('REDIS_DB'),
        ],
        # 12062026 Tests use their own feed database and never talk to RabbitMQ: pushes are recorded in memory.
        'feedRedis' => [
            'class' => \yii\redis\Connection::class,
            'hostname' => env('REDIS_HOST'),
            'port' => env('REDIS_PORT'),
            'database' => 15,
        ],
        # 12072026 Hit counter tests use database 14.
        'hitRedis' => [
            'class' => \yii\redis\Connection::class,
            'hostname' => env('REDIS_HOST'),
            'port' => env('REDIS_PORT'),
            'database' => 14,
        ],
        'rmb' => [
            'class' => \tests\common\_support\RecordingQueue::class,
            # 12062026 AMQP-only options of the production queue are not properties of the recording double.
            'as log' => new \yii\helpers\UnsetArrayValue(),
            'port' => new \yii\helpers\UnsetArrayValue(),
            'user' => new \yii\helpers\UnsetArrayValue(),
            'host' => new \yii\helpers\UnsetArrayValue(),
            'password' => new \yii\helpers\UnsetArrayValue(),
            'vhost' => new \yii\helpers\UnsetArrayValue(),
            'queueName' => new \yii\helpers\UnsetArrayValue(),
            'driver' => new \yii\helpers\UnsetArrayValue(),
        ],
    ],
];
return $config;