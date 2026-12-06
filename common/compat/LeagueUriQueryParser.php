<?php declare(strict_types=1);

namespace League\Uri;

/**
 * Compatibility shim: trntv/yii2-glide 1.x imports League\Uri\QueryParser, which no longer
 * exists in league/uri >= 5.1. Only parse() is used (to sign image URLs), and PHP's parse_str()
 * returns the same key => value array for plain query strings.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
if (!class_exists(QueryParser::class, false)) {
    class QueryParser
    {
        /**
         * # 12062026 Parse a query string into an associative array.
         *
         * @param string|null $query
         * @return array<string,mixed>
         */
        public function parse($query): array
        {
            parse_str((string) $query, $result);
            return $result;
        }
    }
}
