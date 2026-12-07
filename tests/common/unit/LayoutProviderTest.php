<?php declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\components\feed\LayoutProvider;
use template\desktop\family\services\ArticleFeed;
use template\desktop\family\services\ArticleSource;
use Yii;

/**
 * Per-layout data provider: Key-Value Storage only, MySQL when unset or unknown.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class LayoutProviderTest extends Unit
{
    private const KEY = 'layout.family.data_provider';

    protected function _before(): void
    {
        Yii::$app->keyStorage->remove(self::KEY);
    }

    protected function _after(): void
    {
        Yii::$app->keyStorage->remove(self::KEY);
    }

    public function testUnsetDefaultsToDb(): void
    {
        $this->assertSame('db', LayoutProvider::driverFor('family'));
        $this->assertSame('db', LayoutProvider::driverFor('never-heard-of'));
    }

    public function testEveryKnownValueIsHonored(): void
    {
        foreach (LayoutProvider::PROVIDERS as $p) {
            Yii::$app->keyStorage->set(self::KEY, $p);
            $this->assertSame($p, LayoutProvider::driverFor('family'));
        }
    }

    public function testUnknownValueFallsBackToDb(): void
    {
        Yii::$app->keyStorage->set(self::KEY, 'mongodb');
        $this->assertSame('db', LayoutProvider::driverFor('family'));
    }

    # 12062026 .env is the fallback when the key is not set; the key wins when both exist.
    public function testEnvFallbackAndKeyPriority(): void
    {
        putenv('LAYOUT_FAMILY_DATA_PROVIDER=s3');
        $_ENV['LAYOUT_FAMILY_DATA_PROVIDER'] = 's3';
        try {
            $this->assertSame('s3', LayoutProvider::driverFor('family'));
            Yii::$app->keyStorage->set(self::KEY, 'redis');
            $this->assertSame('redis', LayoutProvider::driverFor('family'));
        } finally {
            putenv('LAYOUT_FAMILY_DATA_PROVIDER');
            unset($_ENV['LAYOUT_FAMILY_DATA_PROVIDER']);
        }
    }

    public function testKeyNameAndOptions(): void
    {
        $this->assertSame(self::KEY, LayoutProvider::keyFor('family'));
        $this->assertSame(LayoutProvider::PROVIDERS, array_keys(LayoutProvider::options()));
    }

    private function source(string $kind): ArticleSource
    {
        $n = $kind === 'primary' ? 22 : 11;
        return new class ($n) implements ArticleSource {
            public function __construct(private int $n)
            {
            }
            public function term(int $id): ?\common\models\Term { return null; }
            public function termBySlug(string $slug): ?\common\models\Term { return null; }
            public function list(int $termId, int $limit, int $offset, string $order): array { return []; }
            public function prioritized(int $termId, int $limit): array { return []; }
            public function count(int $termId): int { return $this->n; }
            public function bySlug(string $slug): ?\common\models\Article { return null; }
            public function primaryTermId(int $articleId): int { return 0; }
        };
    }
}
