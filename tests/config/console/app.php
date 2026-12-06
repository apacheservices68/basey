<?php
# 12062026 Console application config for in-process console tests (test DB, file mailer).
return yii\helpers\ArrayHelper::merge(
    require YII_APP_BASE_PATH . '/common/config/base.php',
    require YII_APP_BASE_PATH . '/common/config/console.php',
    require YII_APP_BASE_PATH . '/console/config/console.php',
    require dirname(__DIR__) . '/base.php',
    require dirname(__DIR__) . '/console.php'
);
