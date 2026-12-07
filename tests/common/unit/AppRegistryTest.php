<?php declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\components\app\AppRegistry;
use common\components\feed\LockedConnection;
use common\models\App;
use Yii;

/**
 * domain => slug map: DB rows override .env, .env stays as the fallback.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class AppRegistryTest extends Unit
{
    private const SLUG = 'tregistry';

    protected function _after(): void
    {
        App::deleteAll(['slug' => self::SLUG]);
        AppRegistry::flush();
    }

    /**
     * @dataProvider hosts
     */
    public function testNormalizeHost(string $input, string $expected): void
    {
        $this->assertSame($expected, AppRegistry::normalizeHost($input));
    }

    public static function hosts(): array
    {
        return [
            'scheme port path and case' => ['HTTPS://News.BaoChi.com:8080/x', 'news.baochi.com'],
            'bare host' => ['news.example.com', 'news.example.com'],
            'surrounding spaces' => ['  http://a.b/ ', 'a.b'],
            'empty' => ['', ''],
        ];
    }

    # 12062026 A DB row is exposed under both schemes, so https behind a proxy still matches.
    public function testDbRowIsAvailableForHttpAndHttps(): void
    {
        $this->addApp('reg-one.test', 1);
        $map = AppRegistry::build();
        $this->assertSame(self::SLUG, $map['http://reg-one.test']);
        $this->assertSame(self::SLUG, $map['https://reg-one.test']);
    }

    # 12062026 Same key in .env and DB: the DB slug wins.
    public function testDbOverridesEnv(): void
    {
        $envKey = array_key_first(AppRegistry::build());
        $this->addApp((string)parse_url($envKey, PHP_URL_HOST), 1);
        $this->assertSame(self::SLUG, AppRegistry::build()[$envKey]);
    }

    # 12062026 A disabled row must not hide the .env value.
    public function testDisabledRowFallsBackToEnv(): void
    {
        $before = AppRegistry::build();
        $envKey = array_key_first($before);
        $this->addApp((string)parse_url($envKey, PHP_URL_HOST), 0);
        $this->assertSame($before[$envKey], AppRegistry::build()[$envKey]);
    }

    public function testRowWithoutDomainIsIgnored(): void
    {
        $before = AppRegistry::build();
        $this->addApp(null, 1);
        $this->assertSame($before, AppRegistry::build());
    }

    # 12062026 Saving through the model flushes the cached map immediately.
    public function testSavingAnAppRefreshesTheCachedMap(): void
    {
        AppRegistry::domains();
        $app = new App(['name' => 'T', 'slug' => self::SLUG, 'domain' => 'reg-cache.test', 'status' => 1]);
        $this->assertTrue($app->save());
        $this->assertSame(self::SLUG, AppRegistry::domains()['http://reg-cache.test']);
    }

    # 12062026 No cache file: the .env map answers and MySQL is never asked.
    public function testWithoutCacheFileOnlyEnvIsUsedAndNoQueryRuns(): void
    {
        $this->addApp('reg-nocache.test', 1);
        AppRegistry::flush();
        # 12062026 A locked connection throws on any query, so a clean read proves MySQL was never touched.
        $real = Yii::$app->get('db');
        Yii::$app->set('db', ['class' => LockedConnection::class]);
        try {
            $map = AppRegistry::domains();
        } finally {
            Yii::$app->set('db', $real);
        }
        $this->assertSame(AppRegistry::fromEnv(), $map);
        $this->assertArrayNotHasKey('http://reg-nocache.test', $map);
    }

    public function testRebuildWritesTheCacheFileWithDbRows(): void
    {
        $this->addApp('reg-build.test', 1);
        AppRegistry::flush();
        AppRegistry::rebuild();
        $this->assertSame(self::SLUG, AppRegistry::domains()['http://reg-build.test']);
    }

    # 12062026 Deleting through the model rebuilds the file, so the domain disappears from reads at once.
    public function testDeletingAnAppRebuildsTheCacheFile(): void
    {
        $app = new App(['name' => 'T', 'slug' => self::SLUG, 'domain' => 'reg-del.test', 'status' => 1]);
        $app->save();
        $this->assertArrayHasKey('http://reg-del.test', AppRegistry::domains());
        $app->delete();
        $this->assertArrayNotHasKey('http://reg-del.test', AppRegistry::domains());
    }

    private function addApp(?string $domain, int $status): void
    {
        $app = new App();
        $app->setAttributes(['name' => 'T', 'slug' => self::SLUG, 'domain' => $domain, 'status' => $status, 'description' => ''], false);
        $app->save(false);
    }
}
