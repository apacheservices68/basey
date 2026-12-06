<?php declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\components\app\AppRegistry;
use common\models\App;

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
        $map = AppRegistry::domains(true);
        $this->assertSame(self::SLUG, $map['http://reg-one.test']);
        $this->assertSame(self::SLUG, $map['https://reg-one.test']);
    }

    # 12062026 Same key in .env and DB: the DB slug wins.
    public function testDbOverridesEnv(): void
    {
        $envKey = array_key_first(AppRegistry::domains(true));
        $this->addApp((string)parse_url($envKey, PHP_URL_HOST), 1);
        $this->assertSame(self::SLUG, AppRegistry::domains(true)[$envKey]);
    }

    # 12062026 A disabled row must not hide the .env value.
    public function testDisabledRowFallsBackToEnv(): void
    {
        $before = AppRegistry::domains(true);
        $envKey = array_key_first($before);
        $this->addApp((string)parse_url($envKey, PHP_URL_HOST), 0);
        $this->assertSame($before[$envKey], AppRegistry::domains(true)[$envKey]);
    }

    public function testRowWithoutDomainIsIgnored(): void
    {
        $before = AppRegistry::domains(true);
        $this->addApp(null, 1);
        $this->assertSame($before, AppRegistry::domains(true));
    }

    # 12062026 Saving through the model flushes the cached map immediately.
    public function testSavingAnAppRefreshesTheCachedMap(): void
    {
        AppRegistry::domains();
        $app = new App(['name' => 'T', 'slug' => self::SLUG, 'domain' => 'reg-cache.test', 'status' => 1]);
        $this->assertTrue($app->save());
        $this->assertSame(self::SLUG, AppRegistry::domains()['http://reg-cache.test']);
    }

    private function addApp(?string $domain, int $status): void
    {
        $app = new App();
        $app->setAttributes(['name' => 'T', 'slug' => self::SLUG, 'domain' => $domain, 'status' => $status, 'description' => ''], false);
        $app->save(false);
    }
}
