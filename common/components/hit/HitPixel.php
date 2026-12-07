<?php

declare(strict_types=1);

namespace common\components\hit;

/**
 * The `<img>` that counts a page view. Put it once on an article page.
 *
 * @author Banh Vinh
 */
final class HitPixel
{
    public static function tag(int $articleId): string
    {
        $base = rtrim((string)getenv('HIT_URL'), '/');
        if ($base === '' || (string)getenv('HIT_SECRET') === '') {
            return '';
        }
        $src = $base . '/image.gif?uid=' . HitToken::fromEnv()->issue($articleId);
        return '<img src="' . htmlspecialchars($src, ENT_QUOTES) . '" width="1" height="1" alt="" style="position:absolute;width:1px;height:1px;border:0">';
    }
}
