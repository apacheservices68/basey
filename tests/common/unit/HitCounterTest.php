<?php

declare(strict_types=1);

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\components\hit\HitEndpoint;
use common\components\hit\HitFlusher;
use common\components\hit\HitGuard;
use common\components\hit\HitSink;
use common\components\hit\HitStore;
use common\components\hit\HitToken;
use common\models\Article;

/**
 * Pixel id, request guard, endpoint and the Redis counters / flush into article.views.
 *
 * @author Banh Vinh
 */
class HitCounterTest extends Unit
{
    private const BROWSER = [
        'REQUEST_METHOD' => 'GET', 'REMOTE_ADDR' => '10.0.0.7', 'HTTP_USER_AGENT' => 'Mozilla/5.0 (X11; Linux x86_64) Chrome/130',
        'HTTP_SEC_FETCH_DEST' => 'image', 'HTTP_ACCEPT' => 'image/avif,image/webp,*/*', 'HTTP_REFERER' => 'http://afamily.yii2-starter-kit.localhost/a.htm',
    ];

    private function token(): HitToken
    {
        return new HitToken('test-secret', 3600);
    }

    private function sink(): HitSink
    {
        return new class implements HitSink {
            public array $messages = [];

            public function publish(string $json): void
            {
                $this->messages[] = $json;
            }
        };
    }

    public function testTokenRoundTrip(): void
    {
        $uid = $this->token()->issue(2234, 1000);
        $this->assertSame(2234, $this->token()->parse($uid, 1000));
        $this->assertMatchesRegularExpression('~^[0-9a-z]+-[0-9a-z]+-[A-Za-z0-9_-]{12}$~', $uid);
    }

    public function testTokenRejectsForgedExpiredAndMalformed(): void
    {
        $uid = $this->token()->issue(5, 1000);
        [$id, $exp, $sig] = explode('-', $uid);
        $this->assertNull($this->token()->parse(base_convert('6', 10, 36) . "-$exp-$sig", 1000), 'other article id');
        $this->assertNull($this->token()->parse($uid, 1000 + 7200), 'expired');
        $this->assertNull((new HitToken('another-secret'))->parse($uid, 1000), 'other secret');
        foreach (['', 'abc', 'a-b', 'a-b-c-d', '../../etc-1-2'] as $bad) {
            $this->assertNull($this->token()->parse($bad));
        }
    }

    # 12082026 Signatures containing '-' must parse too; 200 ids always produce several of them.
    public function testEveryIssuedTokenParses(): void
    {
        for ($id = 1; $id <= 200; $id++) {
            $this->assertSame($id, $this->token()->parse($this->token()->issue($id, 1000), 1000));
        }
    }

    public function testGuardAcceptsBrowserImageRequestOnly(): void
    {
        $guard = new HitGuard(['yii2-starter-kit.localhost']);
        $this->assertTrue($guard->looksLikeBrowserImage(self::BROWSER));
        $this->assertFalse($guard->looksLikeBrowserImage(['HTTP_USER_AGENT' => 'curl/8.5', 'HTTP_ACCEPT' => '*/*']), 'curl');
        $this->assertFalse($guard->looksLikeBrowserImage(['HTTP_USER_AGENT' => 'Mozilla/5.0', 'HTTP_ACCEPT' => 'text/html']), 'address bar, no sec-fetch');
        $this->assertFalse($guard->looksLikeBrowserImage(['HTTP_SEC_FETCH_DEST' => 'document'] + self::BROWSER), 'opened as a page');
        $this->assertFalse($guard->looksLikeBrowserImage(['HTTP_REFERER' => 'http://evil.example/'] + self::BROWSER), 'foreign referer');
        $this->assertTrue($guard->looksLikeBrowserImage(['HTTP_REFERER' => ''] + self::BROWSER), 'no referer is allowed');
    }

    public function testEndpointPublishesOnlyValidHits(): void
    {
        $sink = $this->sink();
        $endpoint = new HitEndpoint($this->token(), new HitGuard([]), $sink);
        $uid = $this->token()->issue(42);

        $this->assertTrue($endpoint->count(self::BROWSER, ['uid' => $uid]));
        $this->assertFalse($endpoint->count(['HTTP_USER_AGENT' => 'curl/8'] + self::BROWSER, ['uid' => $uid]));
        $this->assertFalse($endpoint->count(self::BROWSER, ['uid' => 'zz-zz-forgedforged']));
        $this->assertFalse($endpoint->count(self::BROWSER, []));
        $this->assertCount(1, $sink->messages);
        $data = json_decode($sink->messages[0], true);
        $this->assertSame(42, $data['a']);
        $this->assertStringNotContainsString('10.0.0.7', $sink->messages[0], 'raw ip is never published');
        $this->assertStringStartsWith('GIF89a', HitEndpoint::gif());
    }

    public function testStoreCountsOncePerVisitorWindow(): void
    {
        $redis = \Yii::$app->get('hitRedis');
        $redis->executeCommand('FLUSHDB');
        $store = new HitStore($redis);
        $now = time();
        $this->assertTrue($store->record(7, 'visitorA', $now));
        $this->assertFalse($store->record(7, 'visitorA', $now), 'same visitor inside the window');
        $this->assertTrue($store->record(7, 'visitorB', $now));
        $this->assertTrue($store->record(8, 'visitorA', $now), 'other article counts');
        $this->assertSame([7 => 2, 8 => 1], $store->hash($store->dayKey(date('Ymd', $now))));
        $redis->executeCommand('FLUSHDB');
    }

    public function testFlushAddsOnlyTheDelta(): void
    {
        $redis = \Yii::$app->get('hitRedis');
        $redis->executeCommand('FLUSHDB');
        $store = new HitStore($redis);
        $article = new Article(['title' => 'Hit test', 'slug' => 'hit-test-' . uniqid(), 'body' => 'x', 'status' => 1, 'views' => 10]);
        $this->assertTrue($article->save(false));
        $id = (int)$article->id;
        $dates = HitFlusher::recentDates(2);
        $flusher = new HitFlusher($store);

        $store->record($id, 'a', time());
        $store->record($id, 'b', time());
        $this->assertSame(['articles' => 1, 'hits' => 2], $flusher->flush($dates));
        $this->assertSame(12, (int)Article::find()->select('views')->where(['id' => $id])->scalar());

        $this->assertSame(['articles' => 0, 'hits' => 0], $flusher->flush($dates), 'second run adds nothing');
        $store->record($id, 'c', time());
        $this->assertSame(1, $flusher->flush($dates)['hits']);
        $this->assertSame(13, (int)Article::find()->select('views')->where(['id' => $id])->scalar());

        Article::deleteAll(['id' => $id]);
        $redis->executeCommand('FLUSHDB');
    }
}
