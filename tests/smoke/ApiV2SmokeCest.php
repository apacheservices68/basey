<?php

declare(strict_types=1);

namespace tests\smoke;

use tests\Support\SmokeTester;

/**
 * v2 content API over real HTTP (needs a built read model: `feed/rebuild` and the worker).
 * Base URL: SMOKE_URL_API (default: docker network alias).
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class ApiV2SmokeCest
{
    /**
     * @return array{0:int,1:string,2:array<string,string>} status, body, lower-cased response headers
     */
    private function get(string $path, array $headers = [], string $method = 'GET'): array
    {
        $base = rtrim(getenv('SMOKE_URL_API') ?: 'http://api.yii2-starter-kit.internal', '/');
        $context = stream_context_create(['http' => ['method' => $method, 'ignore_errors' => true, 'timeout' => 20, 'header' => implode("\r\n", $headers)]]);
        $body = (string)file_get_contents($base . $path, false, $context);
        $status = (int)(preg_match('#HTTP/\S+ (\d{3})#', (string)($http_response_header[0] ?? ''), $m) ? $m[1] : 0);
        $out = [];
        foreach (array_slice($http_response_header ?? [], 1) as $line) {
            [$name, $value] = array_pad(explode(':', $line, 2), 2, '');
            $out[strtolower(trim($name))] = trim($value);
        }
        return [$status, $body, $out];
    }

    public function pageComesWithBlocks(SmokeTester $I): void
    {
        [$status, $body] = $this->get('/v2/page?app=dailynail&slug=home');
        $json = json_decode($body, true);
        $I->assertSame(200, $status);
        $I->assertSame('dailynail', $json['app']);
        $I->assertNotEmpty($json['page']['layout']);
        $I->assertNotEmpty($json['regions'][0]['blocks'][0]['params']['html']);
    }

    public function unknownPageIs404(SmokeTester $I): void
    {
        $I->assertSame(404, $this->get('/v2/page?app=dailynail&slug=does-not-exist')[0]);
    }

    public function unknownSiteIs404(SmokeTester $I): void
    {
        $I->assertSame(404, $this->get('/v2/page?host=nowhere.invalid')[0]);
    }

    public function etagGivesNotModified(SmokeTester $I): void
    {
        [$status, , $headers] = $this->get('/v2/menu/frontend.vi.afamily');
        $I->assertSame(200, $status);
        $I->assertNotEmpty($headers['etag']);
        $I->assertSame(304, $this->get('/v2/menu/frontend.vi.afamily', ['If-None-Match: ' . $headers['etag']])[0]);
    }

    public function writingIsRefused(SmokeTester $I): void
    {
        $status = $this->get('/v2/page?app=dailynail&slug=home', [], 'POST')[0];
        $I->assertGreaterThanOrEqual(400, $status);
        $I->assertLessThan(500, $status);
    }
}
