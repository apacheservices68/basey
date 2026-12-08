<?php

use yii\log\FileTarget;

# 12082026 Every lane needs its own direct exchange: queues sharing one would each receive every message.
$feedQueue = static fn (string $lane = ''): array => [
    'class'         => \yii\queue\amqp_interop\Queue::class,
    'port'          => getenv('QUEUE_PORT'),
    'user'          => getenv('QUEUE_USER'),
    'host'          => getenv('QUEUE_HOST'),
    'password'      => getenv('QUEUE_AUTH'),
    'vhost'         => getenv('QUEUE_VHOST'),
    'queueName'     => getenv('QUEUE_NAME') . $lane,
    # 12082026 The first lane keeps the default exchange, so jobs already waiting in it are not lost.
    'exchangeName'  => $lane === '' ? 'exchange' : getenv('QUEUE_NAME') . $lane,
    'strictJobType' => false,
    'serializer'    => \yii\queue\serializers\JsonSerializer::class,
    'driver'        => \yii\queue\amqp_interop\Queue::ENQUEUE_AMQP_LIB,
    'as log'        => \yii\queue\LogBehavior::class,
    'ttr'           => 5 * 60, // Max time for anything job handling
    'attempts'      => 5, // Max number of attempts (FeedJob decides retries itself)
];

$config = [
    'name'           => 'Zyz 2.0',
    'vendorPath'     => __DIR__ . '/../../packages',
    'extensions'     => require(__DIR__ . '/../../packages/yiisoft/extensions.php'),
    'sourceLanguage' => 'vi',
    'language'       => 'vi',
    'bootstrap'      => ['log', 'queue', 'rmb', 'rmbLayout', 'rmbBulk'],
//    'bootstrap'      => ['log', 'queue', 'rmb',\zyz_external\counter\config\Bootstrap::class],
    'aliases'        => [
        '@bower'     => '@packages/bower-asset',
        '@old-bower' => __DIR__ . '/../../packages/bower-asset', # 12072026 Composer installs bower packages in bower-asset; the old path no longer exists.
        '@npm'       => '@packages/npm-asset',
    ],
    'modules'        => [
//        'hitCounter' => \zyz_external\counter\Module::class,
    ] ,
    'components'     => [
        'authManager' => [
            'class'           => yii\rbac\DbManager::class,
            'itemTable'       => '{{%rbac_auth_item}}',
            'itemChildTable'  => '{{%rbac_auth_item_child}}',
            'assignmentTable' => '{{%rbac_auth_assignment}}',
            'ruleTable'       => '{{%rbac_auth_rule}}'
        ],

        'cache' => [
            'class' => yii\caching\FileCache::class,
            'cachePath' => '@common/runtime/cache'
        ],

        'fileCache' => [
            'class' => yii\caching\FileCache::class,
            'cachePath' => '@common/runtime/fileCache'
        ],
//        'cache'       => [
//            'class' => \yii\redis\Cache::class,
//            'redis' => [
//                'hostname' => env('REDIS_HOST'),
//                'port'     => env('REDIS_PORT'),
//                'database' => env('REDIS_DB_CACHE'),
//            ]
//        ],

        'commandBus' => [
            'class'       => trntv\bus\CommandBus::class,
            'middlewares' => [
                [
                    'class'                  => trntv\bus\middlewares\BackgroundCommandMiddleware::class,
                    'backgroundHandlerPath'  => '@console/yii',
                    'backgroundHandlerRoute' => 'command-bus/handle',
                ]
            ]
        ],

        'formatter' => [
            'class' => yii\i18n\Formatter::class
        ],

        'glide' => [
            'class'        => trntv\glide\components\Glide::class,
            'sourcePath'   => '@storage/web/source',
            'cachePath'    => '@storage/cache',
            'urlManager'   => 'urlManagerStorage',
            'maxImageSize' => env('GLIDE_MAX_IMAGE_SIZE'),
            'signKey'      => env('GLIDE_SIGN_KEY')
        ],

        'mailer' => [
            'class'         => yii\symfonymailer\Mailer::class, # 12062026 Symfony Mailer replaces abandoned SwiftMailer.
            'messageConfig' => [
                'charset' => 'UTF-8',
                'from'    => env('ADMIN_EMAIL')
            ]
        ],

        'db' => [
            'class'             => yii\db\Connection::class,
            'dsn'               => env('DB_DSN'),
            'username'          => env('DB_USERNAME'),
            'password'          => env('DB_PASSWORD'),
            'tablePrefix'       => env('DB_TABLE_PREFIX'),
            'charset'           => env('DB_CHARSET', 'utf8'),
            'enableSchemaCache' => YII_ENV_PROD,
        ],
        // Comment database
        'dbCm' => [
            'class'             => yii\db\Connection::class,
            'dsn'               => env('DB_DSN_CM'),
            'username'          => env('DB_USERNAME_CM'),
            'password'          => env('DB_PASSWORD_CM'),
            'tablePrefix'       => env('DB_TABLE_PREFIX_CM'),
            'charset'           => env('DB_CHARSET_CM', 'utf8'),
            'enableSchemaCache' => YII_ENV_PROD,
        ],

        'log' => [
//            'traceLevel' => YII_DEBUG ? 3 : 0,
'targets' => [
    'db'   => [
        'class'    => 'yii\log\DbTarget',
        'levels'   => ['error', 'warning'],
        'except'   => ['yii\web\HttpException:*', 'yii\i18n\I18N\*'],
        'prefix'   => function () {
            $url = !Yii::$app->request->isConsoleRequest ? Yii::$app->request->getUrl() : null;
            return sprintf('[%s][%s]', Yii::$app->id, $url);
        },
        'logVars'  => [],
        'logTable' => '{{%system_log}}'
    ],
    'file' => [
        'class'          => FileTarget::class,
        'levels'         => ['error', 'warning'],
        'exportInterval' => 0,
        'logVars'        => []
    ],

],
        ],

        'i18n' => [
            'translations' => [
                '*' => [
                    'class'                 => yii\i18n\PhpMessageSource::class,
                    'basePath'              => '@common/messages',
                    'fileMap'               => [
                        'common'   => 'common.php',
                        'backend'  => 'backend.php',
                        'frontend' => 'frontend.php',
                    ],
                    'on missingTranslation' => [backend\modules\translation\Module::class, 'missingTranslation']
                ],
                /* Uncomment this code to use DbMessageSource
                '*'=> [
                    'class' => yii\i18n\DbMessageSource::class,
                    'sourceMessageTable'=>'{{%i18n_source_message}}',
                    'messageTable'=>'{{%i18n_message}}',
                    'enableCaching' => YII_ENV_DEV,
                    'cachingDuration' => 3600,
                    'on missingTranslation' => [backend\modules\translation\Module::class, 'missingTranslation']
                ],
                */
            ],
        ],

        'fileStorage' => [
            'class'      => trntv\filekit\Storage::class,
            'baseUrl'    => '@storageUrl/source',
            'filesystem' => [
                'class' => common\components\filesystem\LocalFlysystemBuilder::class,
                'path'  => '@storage/web/source'
            ],
            'as log'     => [
                'class'     => common\behaviors\FileStorageLogBehavior::class,
                'component' => 'fileStorage'
            ]
        ],

        'awsStorage' => [
            'class'      => \lib\components\filesystem\AwsStorage::class,
            'baseUrl'    => '@storageUrl/source',
            'filesystem' => [
                'class' => common\components\filesystem\AwsFlysystemBuilder::class,
            ],
            'as log'     => [
                'class'     => common\behaviors\FileStorageLogBehavior::class,
                'component' => 'awsStorage'
            ]
        ],

        'keyStorage' => [
            'class' => common\components\keyStorage\KeyStorage::class
        ],

        'urlManagerBackend'  => \yii\helpers\ArrayHelper::merge(
            [
                'hostInfo' => env('BACKEND_HOST_INFO'),
                'baseUrl'  => env('BACKEND_BASE_URL'),
            ],
            require(Yii::getAlias('@backend/config/_urlManager.php'))
        ),
        'urlManagerFrontend' => \yii\helpers\ArrayHelper::merge(
            [
                'hostInfo' => env('FRONTEND_HOST_INFO'),
                'baseUrl'  => env('FRONTEND_BASE_URL'),
            ],
            require(Yii::getAlias('@frontend/config/_urlManager.php'))
        ),
        'urlManagerStorage'  => \yii\helpers\ArrayHelper::merge(
            [
                'hostInfo' => env('STORAGE_HOST_INFO'),
                'baseUrl'  => env('STORAGE_BASE_URL'),
            ],
            require(Yii::getAlias('@storage/config/_urlManager.php'))
        ),

        //        'queue' => [
        //            'class' => \yii\queue\file\Queue::class,
        //            'path' => '@common/runtime/queue',
        //        ],
        'redis'              => [
            'class'    => \yii\redis\Connection::class,
            'hostname' => env('REDIS_HOST'),
            'port'     => env('REDIS_PORT'),
            'database' => env('REDIS_DB'),
        ],
        # 12062026 Dedicated redis database for the read model (feed), so FLUSH never touches other data.
        'feedRedis'          => [
            'class'    => \yii\redis\Connection::class,
            'hostname' => env('REDIS_HOST'),
            'port'     => env('REDIS_PORT'),
            'database' => (int)env('REDIS_DB_FEED', 2),
        ],
        # 12072026 Hit counters live in their own Redis database so a feed flush never touches them.
        'hitRedis'           => [
            'class'    => \yii\redis\Connection::class,
            'hostname' => env('REDIS_HOST'),
            'port'     => env('REDIS_PORT'),
            'database' => (int)env('REDIS_DB_HIT', 3),
        ],
        'dbHelper'           => [
            'class'   => \common\components\data\DataProvider::class,
            'method'  => getenv('DATA_DRIVER'),
            'prefix'  => getenv('DATA_DRIVER_PREFIX'),
            'servers' => [
//                'redis' => [
//                    'host'     => getenv('REDIS_HOST'),
//                    'port'     => getenv('REDIS_PORT'),
//                    'database' => getenv('REDIS_DATABASE')
//                ],
'db' => []
            ],
        ],
        'queue'              => [
            'class'    => \yii\queue\redis\Queue::class,
            'attempts' => 30000,
            'as log'   => \yii\queue\LogBehavior::class,
            // Other driver options
        ],
        # 12082026 The feed lanes (common\components\feed\FeedLane).
        'rmb'                => $feedQueue(),
        'rmbLayout'          => $feedQueue('_layout'),
        'rmbBulk'            => $feedQueue('_bulk'),
    ],
    'params'         => [
        'adminEmail'       => env('ADMIN_EMAIL'),
        'robotEmail'       => env('ROBOT_EMAIL'),
        # 12062026 App slugs whose root URL "/" renders the page "{app}-home" instead of the starter-kit index.
        # 12072026 Apps whose "/" still shows the starter-kit index; every other app shows its page-builder home page.
        'starterKitHomeApps' => ['defaults', 'bhd', 'news'],
        'availableLocales' => [
            'en-US' => 'English (US)',
            'ru-RU' => 'Русский (РФ)',
            'uk-UA' => 'Українська (Україна)',
            'es'    => 'Español',
            'fr'    => 'Français',
            'vi'    => 'Tiếng Việt',
            'zh-CN' => '简体中文',
            'pl-PL' => 'Polski (PL)',
            'id-ID' => 'Indonesian (Bahasa)',
            'hu-HU' => 'Magyar',
        ],
        'bsVersion'        => '4.x', // bootstrap version
    ],
];

if (YII_ENV_PROD) {
    $config['components']['log']['targets']['email'] = [
        'class'   => yii\log\EmailTarget::class,
        'except'  => ['yii\web\HttpException:*'],
        'levels'  => ['error', 'warning'],
        'message' => ['from' => env('ROBOT_EMAIL'), 'to' => env('ADMIN_EMAIL')]
    ];
}

if (YII_ENV_DEV) {
    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => yii\gii\Module::class
    ];

//    $config['components']['cache'] = [
//        'class' => \yii\caching\DummyCache::class,
//        'cachePath' => '@common/runtime/cache'
//
//    ];
    $config['components']['mailer']['transport'] = [
        # 12062026 Symfony Mailer DSN-style transport (plain SMTP, no TLS for local mail catcher).
        'scheme' => 'smtp',
        'host'   => env('SMTP_HOST'),
        'port'   => env('SMTP_PORT'),
    ];
}

return $config;
