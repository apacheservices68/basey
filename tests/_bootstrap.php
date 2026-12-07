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
# 12062026 Unit tests always read MySQL and use an isolated feed key prefix, whatever .env says.
foreach (['DATA_DRIVER' => 'db', 'DATA_PREFIX' => 'zyztest', 'FEED_S3_BUCKET' => 'feedtest', 'FEED_S3_ENDPOINT' => 'http://s3:9090', 'FEED_ES_URL' => 'http://elasticsearch:9200', 'FEED_SINKS' => 'redis', 'FEED_MIRROR_DIR' => sys_get_temp_dir() . '/zyztest-feed-mirror', 'APP_ENV_FILE' => sys_get_temp_dir() . '/zyztest.env'] as $k => $v) {
    putenv("$k=$v");
    $_ENV[$k] = $_SERVER[$k] = $v;
}
$dotenv->required(['TEST_DB_DSN', 'TEST_DB_USERNAME', 'TEST_DB_PASSWORD']);

require YII_APP_BASE_PATH . '/common/helpers.php';
require YII_APP_BASE_PATH . '/packages/yiisoft/yii2/Yii.php';
require YII_APP_BASE_PATH . '/common/config/bootstrap.php';
Yii::setAlias('@tests', __DIR__);
