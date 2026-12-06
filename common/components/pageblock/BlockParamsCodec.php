<?php

declare(strict_types=1);

namespace common\components\pageblock;

/**
 * Encode/decode block params. New data is JSON; legacy base64(serialize) is still readable.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class BlockParamsCodec
{
    private const JSON_FLAGS = JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE;

    public static function encode(array $params): string
    {
        return json_encode($params, self::JSON_FLAGS);
    }

    # 12062026 Accepts JSON, legacy base64(serialize) or an already decoded array.
    public static function decode(mixed $raw): array
    {
        if (is_array($raw)) {
            return $raw;
        }
        $raw = trim((string)$raw);
        if ($raw === '') {
            return [];
        }
        $decoded = self::isJson($raw) ? json_decode($raw, true) : self::decodeLegacy($raw);
        return is_array($decoded) ? $decoded : [];
    }

    # 12062026 Always returns valid JSON text, converting legacy values on the way.
    public static function normalize(mixed $raw): string
    {
        $raw = is_string($raw) ? trim($raw) : $raw;
        if (is_string($raw) && $raw !== '' && self::isJson($raw) && json_validate($raw)) {
            return $raw;
        }
        return self::encode(self::decode($raw));
    }

    private static function isJson(string $raw): bool
    {
        return $raw[0] === '{' || $raw[0] === '[';
    }

    # 12062026 allowed_classes=false blocks object injection from stored data.
    private static function decodeLegacy(string $raw): mixed
    {
        $binary = base64_decode($raw, true);
        return $binary === false ? null : @unserialize($binary, ['allowed_classes' => false]);
    }
}
