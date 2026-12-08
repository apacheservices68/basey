<?php

declare(strict_types=1);

namespace common\components\arrangement;

use Yii;

/**
 * Preview mode of a frontend page shown inside the "Xếp trang" iframe: wraps every block with its id and tells the
 * backend where the blocks are (postMessage, the two sites are different origins). Opened only with a signed token.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class ArrangementPreview
{
    public const PARAM = 'arrange';

    # 12082026 "{expiry}.{hmac}" so ordinary visitors can never switch the markers on.
    public static function token(int $ttl = 7200, ?int $now = null): string
    {
        $expires = ($now ?? time()) + $ttl;
        return $expires . '.' . self::sign($expires);
    }

    public static function isValid(string $token, ?int $now = null): bool
    {
        [$expires, $signature] = explode('.', $token, 2) + ['', ''];
        return ctype_digit($expires) && (int)$expires >= ($now ?? time()) && hash_equals(self::sign((int)$expires), $signature);
    }

    public static function isActive(): bool
    {
        $request = Yii::$app->request;
        if (!$request instanceof \yii\web\Request) {
            return false;
        }
        $token = $request->get(self::PARAM);
        return is_string($token) && self::isValid($token);
    }

    # 12082026 flow-root gives the wrapper a measurable box; an empty block keeps room for its drop zone.
    public static function wrap(int $blockId, string $html): string
    {
        $style = 'display:flow-root' . (trim($html) === '' ? ';min-height:120px' : '');
        return "<div data-arrange-block=\"$blockId\" style=\"$style\">$html</div>";
    }

    public static function registerReporter(\yii\web\View $view): void
    {
        $origin = json_encode(rtrim((string)env('BACKEND_HOST_INFO'), '/'), JSON_HEX_TAG);
        $view->registerJs(<<<JS
(function () {
    if (window.parent === window) { return; }
    function report() {
        var blocks = Array.prototype.map.call(document.querySelectorAll('[data-arrange-block]'), function (el) {
            var r = el.getBoundingClientRect();
            return {id: +el.getAttribute('data-arrange-block'), x: r.left + window.scrollX, y: r.top + window.scrollY, w: r.width, h: r.height};
        });
        window.parent.postMessage({type: 'arrange:layout', height: document.body.scrollHeight, blocks: blocks}, $origin);
    }
    window.addEventListener('load', report);
    window.addEventListener('resize', report);
    new ResizeObserver(report).observe(document.body);
})();
JS, \yii\web\View::POS_END, 'arrange-preview');
    }

    private static function sign(int $expires): string
    {
        $secret = (string)env('APP_SECRET');
        if ($secret === '') {
            throw new \RuntimeException('APP_SECRET is empty.');
        }
        return hash_hmac('sha256', "arrange|$expires", $secret);
    }
}
