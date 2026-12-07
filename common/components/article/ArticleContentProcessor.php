<?php

declare(strict_types=1);

namespace common\components\article;

/**
 * Derives the secondary article columns from the editor HTML (`content`).
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class ArticleContentProcessor
{
    # 12072026 Tags that point to a file; their URL survives in the plain text.
    private const FILE_TAGS = '~<(img|video|audio|source)\b[^>]*?\bsrc\s*=\s*(["\'])(.*?)\2[^>]*>~is';
    private const LINK_TAG = '~<a\b[^>]*?\bhref\s*=\s*(["\'])(.*?)\1[^>]*>(.*?)</a>~is';

    # 12072026 Plain text for `body`: tags removed, text and file/link URLs kept.
    public function plainText(string $html): string
    {
        $text = preg_replace_callback(self::LINK_TAG, static fn (array $m): string => trim(strip_tags($m[3]) . ' ' . $m[2]), $html) ?? $html;
        $text = preg_replace_callback(self::FILE_TAGS, static fn (array $m): string => ' ' . $m[3] . ' ', $text) ?? $text;
        $text = preg_replace('~</(p|div|h[1-6]|li|tr|blockquote)>|<br\s*/?>~i', "\n", $text) ?? $text;
        $text = html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return $this->tidy($text);
    }

    # 12072026 `content_filtered`: the HTML without control, zero-width and non-breaking space characters.
    public function filtered(string $html): string
    {
        $clean = preg_replace('~[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]|\x{200B}|\x{200C}|\x{200D}|\x{2060}|\x{FEFF}~u', '', $html) ?? $html;
        $clean = str_replace(["\u{00A0}", '&nbsp;'], ' ', $clean);
        return trim(preg_replace('~[ \t]{2,}~', ' ', $clean) ?? $clean);
    }

    private function tidy(string $text): string
    {
        $text = $this->filtered($text);
        $text = preg_replace('~[ \t]*\n[ \t]*~', "\n", $text) ?? $text;
        return trim(preg_replace('~\n{3,}~', "\n\n", $text) ?? $text);
    }
}
