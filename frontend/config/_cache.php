<?php
/**
 * @author Eugene Terentev <eugene@terentev.net>
 */

$cache = [
    'class' => 'yii\caching\FileCache',
    'cachePath' => '@common/runtime/cache',
//    'class' => \yii\redis\Cache::class,
//    'redis' => [
//        'hostname' => env('REDIS_HOST'),
//        'port' => env('REDIS_PORT'),
//        'database' => env('REDIS_DB_CACHE'),
//    ]
];

//if (YII_ENV_DEV) {
//    $cache = [
//        'class' => 'yii\caching\DummyCache'
//    ];
//}

return $cache;
