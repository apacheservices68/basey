<?php declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use Yii;

/**
 * Infrastructure sanity: database and redis are reachable from the app.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class DbConnectionTest extends Unit
{
    # 12062026 Test DB must be reachable and migrated.
    public function testDbConnection(): void
    {
        $db = Yii::$app->getDb();
        $db->open();
        $this->assertTrue($db->getIsActive());
        $this->assertNotEmpty($db->createCommand('SELECT VERSION()')->queryScalar());
    }

    # 12062026 Redis answers PING (used by cache and queue).
    public function testRedisConnection(): void
    {
        $redis = Yii::$app->redis;
        $redis->open();
        $this->assertTrue($redis->getIsActive());
        $this->assertNotEmpty($redis->executeCommand('PING'));
    }
}
