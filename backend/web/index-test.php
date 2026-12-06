<?php
// Bootstrapping tests environment
require(__DIR__ . '/../../tests/bootstrap.php');
require(__DIR__ . '/../../packages/autoload.php');

// NOTE: Make sure this file is not accessible when deployed to production
if (YII_ENV !== 'test') {
    die('You are not allowed to access this file.');
}

// Environment
require(__DIR__ . '/../../common/env.php');

// Yii
require(__DIR__ . '/../../packages/yiisoft/yii2/Yii.php');

// Bootstrap application
require(__DIR__ . '/../../common/config/bootstrap.php');
require(__DIR__ . '/../config/bootstrap.php');

$config = yii\helpers\ArrayHelper::merge(
    require(__DIR__ . '/../../common/config/base.php'),
    require(__DIR__ . '/../../common/config/web.php'),
    require(__DIR__ . '/../config/base.php'),
    require(__DIR__ . '/../config/web.php'),
    require(__DIR__ . '/../../tests/config/base.php'),
    require(__DIR__ . '/../../tests/config/common/acceptance.php'),
    require(__DIR__ . '/../../tests/config/backend/acceptance.php')
);
//var_dump($config['components']);die;
unset($config['components']['cache']['cachePath']);

try {
    (new yii\web\Application($config))->run();
} catch (\yii\base\InvalidConfigException $e) {
    var_dump($e->getMessage());
}
