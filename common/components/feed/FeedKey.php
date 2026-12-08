<?php

declare(strict_types=1);

namespace common\components\feed;

/**
 * Names of the feed keys, shared by the writer and the readers. FeedStore adds the `<prefix>:feed:` part.
 * Every name is described in docs/redis-flow.md.
 *
 * # 12082026 common/components/data/RedisCacheLayer still spells its own names; keep them equal.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class FeedKey
{
    public const ARTICLE_SLUGS = 'artslug';
    public const APPS = 'apps';
    # 12082026 article_meta.priority levels, most important first.
    public const PRIORITY_LEVELS = [1, 2, 3];
    # 12082026 A weekly list keeps this many articles per scope.
    public const TRENDING_SIZE = 100;

    public static function article(int|string $id): string
    {
        return "art:$id";
    }

    public static function card(int|string $id): string
    {
        return "card:$id";
    }

    # 12082026 The lists an article is in, so a later sync can remove it from the ones it left.
    public static function memberships(int $articleId): string
    {
        return "m:$articleId";
    }

    # 12082026 Scope of a list: a term wins, term 0 means the whole taxonomy.
    public static function scope(int $termId, int $taxonomyId): string
    {
        return $termId > 0 ? "t:$termId" : "x:$taxonomyId";
    }

    # 12082026 Tags only have a latest list: l:g:<id>.
    public static function tagScope(int $tagId): string
    {
        return "g:$tagId";
    }

    public static function tag(int $id): string
    {
        return "tag:$id";
    }

    public static function tagSlug(string $slug): string
    {
        return "tagslug:$slug";
    }

    public static function latest(string $scope): string
    {
        return "l:$scope";
    }

    public static function mostViewed(string $scope): string
    {
        return "v:$scope";
    }

    # 12082026 One list per level, so a reader never has to cut a mixed list before sorting it.
    public static function prioritized(int $level, string $scope): string
    {
        return "p$level:$scope";
    }

    public static function trending(string $scope): string
    {
        return "v7:$scope";
    }

    public static function termPriority(int $level, int $termId): string
    {
        return "tp$level:t:$termId";
    }

    public static function term(int|string $id): string
    {
        return "term:$id";
    }

    public static function termSlug(int $taxonomyId, string $slug): string
    {
        return "termslug:$taxonomyId:$slug";
    }

    # 12082026 Slug alone is not unique across taxonomies; kept for the legacy readers.
    public static function legacyTermSlug(string $slug): string
    {
        return "termslug:$slug";
    }

    public static function termFull(int $id): string
    {
        return "termfull:$id";
    }

    public static function termFullSlug(string $slug): string
    {
        return "termfullslug:$slug";
    }

    public static function termFullScopedSlug(int $taxonomyId, string $slug): string
    {
        return "termfullslug:$taxonomyId:$slug";
    }

    public static function page(int $id): string
    {
        return "page:$id";
    }

    public static function pageSlug(string $slug): string
    {
        return "pageslug:$slug";
    }

    public static function pageBlocks(int $pageId): string
    {
        return "pageblocks:$pageId";
    }

    public static function block(int $id): string
    {
        return "block:$id";
    }

    public static function menu(string $key): string
    {
        return "menu:$key";
    }

    public static function keyStorage(string $key): string
    {
        return "ks:$key";
    }

    public static function arrangement(int $pageId, int $blockId, ?int $position = null): string
    {
        return "arr:$pageId:$blockId" . ($position === null ? '' : ":$position");
    }
}
