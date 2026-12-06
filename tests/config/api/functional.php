<?php
/**
 * Application configuration for frontend functional tests
 */
$config = yii\helpers\ArrayHelper::merge(
    require(YII_APP_BASE_PATH . '/common/config/base.php'),
    require(YII_APP_BASE_PATH . '/common/config/web.php'),
    require(YII_APP_BASE_PATH . '/api/config/base.php'),
    require(YII_APP_BASE_PATH . '/api/config/web.php'),
    require(dirname(__DIR__) . '/base.php'),
    require(dirname(__DIR__) . '/common/functional.php'),
    # 12062026 No real webroot in tests, so point the asset manager at the api web dir explicitly.
    ['components' => ['assetManager' => ['basePath' => YII_APP_BASE_PATH . '/api/web/assets']]]
);
return $config;