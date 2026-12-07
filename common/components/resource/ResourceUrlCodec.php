<?php

declare(strict_types=1);

namespace common\components\resource;

/**
 * Keeps resource-tool files domain-free inside article HTML.
 *
 * - {@see compact()} (on save): `<img src="http://storage.host/source/zyz/r/a.jpg">` -> `<img src="/source/zyz/r/a.jpg" alt_source_from="rs">`
 * - {@see expand()} (on display): the reverse, using the CURRENT `RESOURCE_URL`, so a domain change never touches stored articles.
 *
 * The same rule applies to `src` of img/video/audio/source and `href` of a. Signed glide URLs (`/cache/...?w=440&s=...`)
 * keep working because the signature does not cover the host.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class ResourceUrlCodec
{
    public const MARKER = 'alt_source_from';
    public const SOURCE = 'rs';

    private const TAG = '/<(img|video|audio|source|a)\b([^>]*)>/i';

    /**
     * @param string|null $origin e.g. "http://storage.yii2-starter-kit.localhost"; defaults to env RESOURCE_URL
     */
    public function __construct(private readonly ?string $origin = null)
    {
    }

    public static function default(): self
    {
        return new self();
    }

    # 12072026 Store form: strip the storage origin from resource URLs and flag the tag.
    public function compact(?string $html): string
    {
        $html = (string)$html;
        $host = $this->host();
        if ($host === null || $html === '') {
            return $html;
        }
        $origin = '#^https?://' . preg_quote($host, '#') . '(?=/)#i';
        return (string)preg_replace_callback(self::TAG, function (array $m) use ($origin): string {
            [$whole, $tag, $attrs] = $m;
            $attribute = $this->attributeOf($tag);
            if ($this->hasMarker($attrs) || !preg_match($this->attrPattern($attribute), $attrs, $a) || !preg_match($origin, $a['value'])) {
                return $whole;
            }
            $relative = (string)preg_replace($origin, '', $a['value'], 1);
            $attrs = str_replace($a[0], $attribute . '=' . $a['quote'] . $relative . $a['quote'], $attrs);
            return '<' . $tag . $this->withMarker($attrs) . '>';
        }, $html);
    }

    # 12072026 Display form: put the current storage origin back on flagged tags (the flag itself is removed).
    public function expand(?string $html): string
    {
        $html = (string)$html;
        $base = $this->base();
        if ($base === '' || !str_contains($html, self::MARKER)) {
            return $html;
        }
        return (string)preg_replace_callback(self::TAG, function (array $m) use ($base): string {
            [$whole, $tag, $attrs] = $m;
            if (!$this->hasMarker($attrs)) {
                return $whole;
            }
            $attribute = $this->attributeOf($tag);
            if (preg_match($this->attrPattern($attribute), $attrs, $a) && str_starts_with($a['value'], '/') && !str_starts_with($a['value'], '//')) {
                $attrs = str_replace($a[0], $attribute . '=' . $a['quote'] . $base . $a['value'] . $a['quote'], $attrs);
            }
            return '<' . $tag . $this->withoutMarker($attrs) . '>';
        }, $html);
    }

    private function attributeOf(string $tag): string
    {
        return strtolower($tag) === 'a' ? 'href' : 'src';
    }

    private function attrPattern(string $attribute): string
    {
        return '/(?<![\w-])' . $attribute . '\s*=\s*(?<quote>["\'])(?<value>.*?)\k<quote>/is';
    }

    private function hasMarker(string $attrs): bool
    {
        return (bool)preg_match('/(?<![\w-])' . self::MARKER . '\s*=/i', $attrs);
    }

    private function withMarker(string $attrs): string
    {
        $marker = ' ' . self::MARKER . '="' . self::SOURCE . '"';
        return preg_match('#\s*/\s*$#', $attrs) ? (string)preg_replace('#\s*/\s*$#', $marker . ' /', $attrs, 1) : $attrs . $marker;
    }

    private function withoutMarker(string $attrs): string
    {
        return (string)preg_replace('/\s+' . self::MARKER . '\s*=\s*(["\'])[^"\']*\1/i', '', $attrs);
    }

    private function base(): string
    {
        return rtrim((string)($this->origin ?? env('RESOURCE_URL', '')), '/');
    }

    private function host(): ?string
    {
        $host = parse_url($this->base(), PHP_URL_HOST);
        $port = parse_url($this->base(), PHP_URL_PORT);
        return is_string($host) && $host !== '' ? $host . ($port ? ':' . $port : '') : null;
    }
}
