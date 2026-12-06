<?php
/**
 * Global test bootstrap. Works on any environment: values come from real
 * environment variables first (docker/CI) and fall back to the local .env file.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */

# 12062026 Single composer autoloader (vendor-dir is "packages").
require dirname(__DIR__) . '/packages/autoload.php';

# 12062026 Test constants must exist before any application config is loaded.
defined('YII_DEBUG') or define('YII_DEBUG', true);
defined('YII_ENV') or define('YII_ENV', 'test');
defined('YII_APP_BASE_PATH') or define('YII_APP_BASE_PATH', dirname(__DIR__));

# 12062026 safeLoad() does not fail when .env is missing (CI), and never overrides real env vars.
$dotenv = \Dotenv\Dotenv::createUnsafeImmutable(YII_APP_BASE_PATH);
$dotenv->safeLoad();
$dotenv->required(['TEST_DB_DSN', 'TEST_DB_USERNAME', 'TEST_DB_PASSWORD']);

require YII_APP_BASE_PATH . '/common/helpers.php';
require YII_APP_BASE_PATH . '/packages/yiisoft/yii2/Yii.php';
require YII_APP_BASE_PATH . '/common/config/bootstrap.php';
Yii::setAlias('@tests', __DIR__);
