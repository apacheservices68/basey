<?php
/**
 * Application config for common unit tests
 */
return yii\helpers\ArrayHelper::merge(
    require(YII_APP_BASE_PATH . '/common/config/base.php'),
    require(dirname(__DIR__) . '/base.php'),
    [
        'id' => 'app-common',
        'basePath' => YII_APP_BASE_PATH,
        # 12062026 Blameable behaviors resolve the current user; unit tests need the component defined.
        'components' => [
            'user' => ['class' => yii\web\User::class, 'identityClass' => common\models\User::class],
            # 12062026 Models with CacheInvalidateBehavior flush this one; tests do not need a real frontend cache.
            'frontendCache' => ['class' => yii\caching\DummyCache::class],
        ],
    ]
);
