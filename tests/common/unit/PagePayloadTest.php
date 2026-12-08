<?php

declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\components\feed\FeedReader;
use common\components\feed\FeedStore;
use common\components\pageblock\PagePayload;

/**
 * The page and article JSON served to frontends is built from the Redis read model only.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class PagePayloadTest extends Unit
{
    private FeedStore $store;

    protected function _before(): void
    {
        $this->store = FeedStore::app();
        $this->store->flush();
    }

    protected function _after(): void
    {
        $this->store->flush();
    }

    private function put(array ...$commands): void
    {
        $this->store->atomic($commands);
    }

    # 12072026 Blocks come grouped by region in region order, with params decoded (JSON and legacy base64 serialize alike).
    public function testPageIsAssembledByRegion(): void
    {
        $this->put(
            $this->store->set('pageslug:site-home', ['id' => 7, 'slug' => 'site-home', 'title' => 'Home', 'layout' => 'nolayout', 'display_type' => 'main', 'creator' => 1]),
            $this->store->set('pageblocks:7', ['rows' => [['region' => 1, 'block_id' => 12], ['region' => 0, 'block_id' => 11]]]),
            $this->store->set('block:11', ['id' => 11, 'name' => 'a', 'type' => 'html', 'params' => '{"html":"<p>x</p>"}', 'creator' => 1]),
            $this->store->set('block:12', ['id' => 12, 'name' => 'b', 'type' => 'menu', 'params' => base64_encode(serialize(['key' => 'm1']))]),
        );

        $payload = (new PagePayload(new FeedReader($this->store)))->build('site', 'home');

        $this->assertSame('Home', $payload['page']['title']);
        $this->assertSame('home', $payload['page']['slug']);
        $this->assertArrayNotHasKey('creator', $payload['page']);
        $this->assertSame([0, 1], array_column($payload['regions'], 'region'));
        $this->assertSame(['html' => '<p>x</p>'], $payload['regions'][0]['blocks'][0]['params']);
        $this->assertSame(['key' => 'm1'], $payload['regions'][1]['blocks'][0]['params']);
        $this->assertArrayNotHasKey('creator', $payload['regions'][0]['blocks'][0]);
    }

    # 12072026 A page that is not in the read model is null (the API answers 404).
    public function testMissingPageIsNull(): void
    {
        $this->assertNull((new PagePayload(new FeedReader($this->store)))->build('site', 'nope'));
    }

    # 12072026 Lists come newest first, hide future articles and report the total.
    public function testArticleListAndDetail(): void
    {
        $now = 2000000000;
        $this->put(
            $this->store->set('card:1', ['id' => 1, 'slug' => 'a', 'title' => 'A', 'published_at' => $now - 20, 'views' => 5]),
            $this->store->set('card:2', ['id' => 2, 'slug' => 'b', 'title' => 'B', 'published_at' => $now - 10, 'views' => 9]),
            $this->store->set('card:3', ['id' => 3, 'slug' => 'c', 'title' => 'C', 'published_at' => $now + 100, 'views' => 1]),
            ['ZADD', [$this->store->key('l:t:5'), (string)($now - 20), '1']],
            ['ZADD', [$this->store->key('l:t:5'), (string)($now - 10), '2']],
            ['ZADD', [$this->store->key('l:t:5'), (string)($now + 100), '3']],
            ['ZADD', [$this->store->key('v:t:5'), '5', '1']],
            ['ZADD', [$this->store->key('v:t:5'), '9', '2']],
            $this->store->set('art:2', ['id' => 2, 'slug' => 'b', 'title' => 'B', 'published_at' => $now - 10, 'content' => '<p>b</p>', 'body' => 'b']),
            $this->store->set('art:3', ['id' => 3, 'slug' => 'c', 'title' => 'C', 'published_at' => $now + 100]),
            ['HSET', [$this->store->key('artslug'), 'b', '2']],
            ['HSET', [$this->store->key('artslug'), 'c', '3']],
        );
        $reader = new FeedReader($this->store, $now);

        $latest = $reader->articles(5, 10, 0);
        $this->assertSame([2, 1], array_map('intval', array_column($latest['items'], 'id')));
        $this->assertSame(2, $latest['total']);
        $this->assertSame([2, 1], array_map('intval', array_column($reader->articles(5, 10, 0, FeedReader::ORDER_VIEWS)['items'], 'id')));
        $this->assertSame('b', $reader->article('b')['slug']);
        $this->assertNull($reader->article('c'), 'future article is hidden');
        $this->assertNull($reader->article('zzz'));
    }

    # 12072026 Term 0 + taxonomy reads the `x` lists; highlighted puts priority 1 first and pads with the latest.
    public function testTaxonomyListAndHighlighted(): void
    {
        $now = 2000000000;
        $this->put(
            $this->store->set('card:1', ['id' => 1, 'slug' => 'a', 'title' => 'A', 'published_at' => $now - 30, '_priority' => 2]),
            $this->store->set('card:2', ['id' => 2, 'slug' => 'b', 'title' => 'B', 'published_at' => $now - 20, '_priority' => 1]),
            $this->store->set('card:3', ['id' => 3, 'slug' => 'c', 'title' => 'C', 'published_at' => $now - 10, '_priority' => 0]),
            ['ZADD', [$this->store->key('l:x:9'), (string)($now - 30), '1', (string)($now - 20), '2', (string)($now - 10), '3']],
            ['ZADD', [$this->store->key('p2:x:9'), (string)($now - 30), '1']],
            ['ZADD', [$this->store->key('p1:x:9'), (string)($now - 20), '2']],
        );
        $reader = new FeedReader($this->store, $now);

        $this->assertSame([3, 2, 1], array_map('intval', array_column($reader->articles(0, 10, 0, FeedReader::ORDER_LATEST, 9)['items'], 'id')));
        $this->assertSame([2, 1, 3], array_map('intval', array_column($reader->highlighted(0, 3, 9), 'id')), 'priority 1, 2, then padded');
        $this->assertSame([2], array_map('intval', array_column($reader->highlighted(0, 1, 9), 'id')));
    }

    # 12082026 An old level 1 story stays on top however many newer level 2 stories exist.
    public function testOldTopStoryIsNotPushedOutByNewerLowerLevels(): void
    {
        $now = 2000000000;
        $commands = [
            $this->store->set('card:1', ['id' => 1, 'slug' => 'top', 'title' => 'Top', 'published_at' => $now - 5000, '_priority' => 1]),
            ['ZADD', [$this->store->key('p1:x:9'), (string)($now - 5000), '1']],
        ];
        for ($id = 2; $id <= 70; $id++) {
            $commands[] = $this->store->set("card:$id", ['id' => $id, 'slug' => "s$id", 'title' => "S$id", 'published_at' => $now - $id, '_priority' => 2]);
            $commands[] = ['ZADD', [$this->store->key('p2:x:9'), (string)($now - $id), (string)$id]];
        }
        $this->put(...$commands);

        $items = (new FeedReader($this->store, $now))->highlighted(0, 3, 9);
        $this->assertSame([1, 2, 3], array_map('intval', array_column($items, 'id')));
    }
}
