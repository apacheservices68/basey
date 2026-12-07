<?php

declare(strict_types=1);

# 12072026 Pixel endpoint: plain PHP, no Yii application. It answers the gif first and counts afterwards.
require __DIR__ . '/../../packages/autoload.php';
require __DIR__ . '/../../common/env.php';

# 12072026 The `common` namespace is mapped by Yii's bootstrap, which this endpoint does not run.
spl_autoload_register(static function (string $class): void {
    $prefix = 'common\\components\\hit\\';
    if (str_starts_with($class, $prefix)) {
        require __DIR__ . '/../../common/components/hit/' . substr($class, strlen($prefix)) . '.php';
    }
});

use common\components\hit\AmqpHitSink;
use common\components\hit\HitEndpoint;
use common\components\hit\HitGuard;
use common\components\hit\HitToken;

$gif = HitEndpoint::gif();
header('Content-Type: image/gif');
header('Content-Length: ' . strlen($gif));
# 12072026 Never cached: a cached pixel would hide every later view from the server.
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');
header('Cross-Origin-Resource-Policy: cross-origin');
header('X-Content-Type-Options: nosniff');
echo $gif;

if (function_exists('fastcgi_finish_request')) {
    fastcgi_finish_request();
}

try {
    $sink = new AmqpHitSink();
    $hosts = array_filter(array_map('trim', explode(',', (string)getenv('HIT_ALLOWED_HOSTS'))));
    (new HitEndpoint(HitToken::fromEnv(), new HitGuard($hosts), $sink, (bool)getenv('HIT_TRUST_PROXY')))->count($_SERVER, $_GET);
    $sink->close();
} catch (Throwable $e) {
    # 12072026 Counting must never break the page; the failure is only logged.
    error_log('hit endpoint: ' . $e->getMessage());
}
