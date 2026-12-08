<?php

declare(strict_types=1);

namespace common\components\feed;

/**
 * Cache tags of web-next that a feed change makes stale. They must equal the tags of web-next/src/lib/api.ts.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class CacheTags
{
    /**
     * @param array|null ...$versions the article json before and after the change (null = not published)
     * @return string[]
     */
    public static function article(?array ...$versions): array
    {
        $tags = [];
        foreach (array_filter($versions) as $row) {
            $tags[] = 'article:' . $row['slug'];
            foreach ($row['_terms'] ?? [] as $term) {
                # 12082026 Same bytes as JSON.stringify(scope) in Next: integer ids, no spaces.
                $tags[] = 'articles:' . json_encode(['term' => (int)$term['term_id']]);
                $tags[] = 'articles:' . json_encode(['taxonomy' => (int)$term['taxonomy_id']]);
            }
        }
        return array_values(array_unique($tags));
    }

    /**
     * @return string[]
     */
    public static function term(int $id, ?array ...$versions): array
    {
        $tags = ["term:$id"];
        foreach (array_filter($versions) as $row) {
            $tags[] = "termslug:{$row['taxonomy_id']}:{$row['slug']}";
        }
        return array_values(array_unique($tags));
    }

    /**
     * Next tags a page by app slug, or by host when it has no app mapping of its own, so both are sent.
     *
     * @param string[] $slugs full page slugs, "{app}-{page}"
     * @param array<string,string> $domains url => app slug (AppRegistry::domains)
     * @return string[]
     */
    public static function pages(array $slugs, array $domains): array
    {
        $tags = [];
        foreach ($slugs as $full) {
            # 12082026 The first dash covers apps that have no domain yet.
            $apps = str_contains($full, '-') ? [strstr($full, '-', true)] : [];
            foreach (array_unique([...$apps, ...array_values($domains)]) as $app) {
                if (!str_starts_with($full, "$app-")) {
                    continue;
                }
                $page = substr($full, strlen($app) + 1);
                $tags[] = "page:$app:$page";
                foreach (array_keys($domains, $app, true) as $url) {
                    $tags[] = 'page:' . parse_url($url, PHP_URL_HOST) . ":$page";
                }
            }
        }
        return array_values(array_unique($tags));
    }
}
