<?php

use mdm\admin\components\AccessControl;
use mdm\admin\controllers\AssignmentController;

$config = [
    'homeUrl' => Yii::getAlias('@backendUrl'),
    'controllerNamespace' => 'backend\controllers',
    'defaultRoute' => 'timeline-event/index',
    # 12062026 Backend runs on Bootstrap 5: kartik widgets read bsVersion, GridView pager is swapped below.
    'params' => [
        'bsVersion' => '5.x',
    ],
    'container' => [
        'definitions' => [
            \yii\widgets\LinkPager::class => \yii\bootstrap5\LinkPager::class,
        ],
    ],
    'components' => [
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'request' => [
            'cookieValidationKey' => env('BACKEND_COOKIE_VALIDATION_KEY'),
            'baseUrl' => env('BACKEND_BASE_URL'),
        ],
        'user' => [
            'class' => yii\web\User::class,
            'identityClass' => common\models\User::class,
            'loginUrl' => ['sign-in/login'],
            'enableAutoLogin' => true,
            'as afterLogin' => common\behaviors\LoginTimestampBehavior::class,
        ],
//        'authManager' => [
//            'class' => 'yii\rbac\PhpManager', // or use 'yii\rbac\DbManager'
//        ]
    ],
//    'as access' => [
//        'class'        => AccessControl::class,
//        'allowActions' => [
//            'sign-in/login',
//            'sign-in/logout',
//            'site/captcha',
//            'site/security',
//        ]
//    ],
    'modules' => [
        'content' => [
            'class' => backend\modules\content\Module::class,
        ],
        'widget' => [
            'class' => backend\modules\widget\Module::class,
        ],
        'file' => [
            'class' => backend\modules\file\Module::class,
        ],
        'system' => [
            'class' => backend\modules\system\Module::class,
        ],
        'translation' => [
            'class' => backend\modules\translation\Module::class,
        ],
        'rbac' => [
            'class' => backend\modules\rbac\Module::class,
            'defaultRoute' => 'rbac-auth-item/index',
        ],
        'admin'       => [
            'class'         => \mdm\admin\Module::class,
            'controllerMap' => [
                'assignment' => [
                    'class'         => AssignmentController::class,
                    'idField'       => 'id',
                    'usernameField' => 'username',
                ],
            ],
            'layout'        => 'left-menu',
            'mainLayout'    => '@backend/views/layouts/main.php',
            'menus'         => [
                'assignment' => [
                    'label' => 'Grand Access' // change label
                ],
                #'route' => null, // disable menu route
            ]
        ],
        'pb' => [
            'class' => \backend\modules\pb\Module::class,
        ],
        'rs' => [
            'class' => \backend\modules\resource\Module::class,
        ]
    ],

    'as access' => [
        'class'        => AccessControl::class,
        'allowActions' => [
            'sign-in/login',
            'sign-in/logout',
            'site/captcha',
            'site/security',
        ],
    ],
//    'as globalAccess' => [
//        'class' => common\behaviors\GlobalAccessBehavior::class,
//        'rules' => [
//            [
//                'controllers' => ['sign-in'],
//                'allow' => true,
//                'roles' => ['?'],
//                'actions' => ['login'],
//            ],
//            [
//                'controllers' => ['sign-in'],
//                'allow' => true,
//                'roles' => ['@'],
//                'actions' => ['logout'],
//            ],
//            [
//                'controllers' => ['site'],
//                'allow' => true,
//                'roles' => ['?', '@'],
//                'actions' => ['error'],
//            ],
//            [
//                'controllers' => ['debug/default'],
//                'allow' => true,
//                'roles' => ['?'],
//            ],
//            [
//                'controllers' => ['user'],
//                'allow' => true,
//                'roles' => ['administrator'],
//            ],
//            [
//                'controllers' => ['user'],
//                'allow' => false,
//            ],
//            [
//                'allow' => true,
//                'roles' => ['manager', 'administrator'],
//            ],
//        ],
//    ],
];

if (YII_ENV_DEV) {
    $config['modules']['gii'] = [
        'class' => yii\gii\Module::class,
        'generators' => [
            'crud' => [
                'class' => yii\gii\generators\crud\Generator::class,
                'templates' => [
                    'yii2-starter-kit' => Yii::getAlias('@backend/views/_gii/templates'),
                ],
                'template' => 'yii2-starter-kit',
                'messageCategory' => 'backend',
            ],
        ],
    ];
}

return $config;
