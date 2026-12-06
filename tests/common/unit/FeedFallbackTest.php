<?php declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\components\feed\FeedIndexer;
use common\components\feed\FeedStore;
use template\desktop\family\services\ArticleSource;
use template\desktop\family\services\RedisArticleSource;

/**
 * MySQL is consulted only while the feed has never been built; afterwards a missing key is a real "not found".
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class FeedFallbackTest extends Unit
{
    private FeedStore $store;
    private int $calls = 0;

    protected function _before(): void
    {
        $this->store = FeedStore::app();
        $this->store->flush();
        $this->calls = 0;
    }

    protected function _after(): void
    {
        $this->store->flush();
    }

    private function counting(): ArticleSource
    {
        $self = $this;
        return new class($self) implements ArticleSource {
            public function __construct(private object $t)
            {
            }

            private function hit(): void
            {
                (fn () => $this->calls++)->call($this->t);
            }

            public function term(int $id): ?\common\models\Term { $this->hit(); return null; }
            public function termBySlug(string $slug): ?\common\models\Term { $this->hit(); return null; }
            public function list(int $termId, int $limit, int $offset, string $order): array { $this->hit(); return []; }
            public function count(int $termId): int { $this->hit(); return 0; }
            public function bySlug(string $slug): ?\common\models\Article { $this->hit(); return null; }
            public function primaryTermId(int $articleId): int { $this->hit(); return 0; }
        };
    }

    public function testEmptyFeedFallsBackToMysql(): void
    {
        $source = new RedisArticleSource($this->store, $this->counting());
        $source->bySlug('x');
        $source->list(0, 5, 0, 'latest');
        $source->count(0);
        $source->termBySlug('x');
        $this->assertSame(4, $this->calls);
    }

    public function testBuiltFeedNeverTouchesMysqlForAMiss(): void
    {
        (new FeedIndexer($this->store))->syncApps();
        $source = new RedisArticleSource($this->store, $this->counting());
        $this->assertNull($source->bySlug('x'));
        $this->assertSame([], $source->list(0, 5, 0, 'latest'));
        $this->assertSame(0, $source->count(0));
        $this->assertNull($source->termBySlug('x'));
        $this->assertSame(0, $this->calls);
    }

    public function testWithoutFallbackAnEmptyFeedIsJustEmpty(): void
    {
        $source = new RedisArticleSource($this->store);
        $this->assertNull($source->bySlug('x'));
        $this->assertSame([], $source->list(0, 5, 0, 'latest'));
    }
}
