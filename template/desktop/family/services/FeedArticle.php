<?php

declare(strict_types=1);

namespace template\desktop\family\services;

use common\models\Article;

/**
 * An Article rebuilt from a feed row. It never asks MySQL for the table schema.
 *
 * # 12062026 Plain ActiveRecord reads SHOW COLUMNS / SHOW CREATE TABLE on first use, which would touch MySQL on a
 * page that must be served 100% from the feed. Attributes are the fixed column list below instead.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class FeedArticle extends Article
{
    private const COLUMNS = [
        'id', 'slug', 'title', 'body', 'view', 'category_id', 'thumbnail_base_url', 'thumbnail_path', 'status',
        'created_by', 'updated_by', 'published_at', 'created_at', 'updated_at', 'content', 'content_filtered',
        'description', 'keyword', 'excerpt', 'name', 'author_name', 'layout', 'password', 'guid', 'type', 'lang',
        'cmt_allowed', 'parent', 'total_cmt', 'total_meta', 'total_resource', 'views', 'like', 'rating_score',
        'rating_avg',
    ];

    public function attributes(): array
    {
        return self::COLUMNS;
    }
}
