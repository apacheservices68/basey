<?php
return [
    'id' => 'console',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'console\controllers',
    # 12082026 Whatever a console process publishes (import, seeder, hit flush) waits in the bulk lane.
    'params' => ['feed.bulk' => true],
    'components' => [
        # 12062026 Models with CacheInvalidateBehavior flush the frontend cache, so console needs the same component as backend.
        'frontendCache' => require Yii::getAlias('@frontend/config/_cache.php'),
    ],
    'controllerMap' => [
        'command-bus' => [
            'class' => trntv\bus\console\BackgroundBusController::class,
        ],
        'message' => [
            'class' => console\controllers\ExtendedMessageController::class
        ],
        'migrate' => [
            'class' => yii\console\controllers\MigrateController::class,
            'migrationPath' => '@common/migrations/db',
            'migrationTable' => '{{%system_db_migration}}'
        ],
        'rbac-migrate' => [
            'class' => console\controllers\RbacMigrateController::class,
            'migrationPath' => '@common/migrations/rbac/',
            'migrationTable' => '{{%system_rbac_migration}}',
            'templateFile' => '@common/rbac/views/migration.php'
        ],
        # 12062026 yii2-shell is abandoned and conflicts with current psysh; use `php packages/bin/psysh` instead.
        //'shell' => [
        //    'class' => \yii\shell\ShellController::class,
        //]
    ],
];
