<?php

declare(strict_types=1);

namespace template\desktop\family\services;

use common\models\Term;

/**
 * A Term rebuilt from a feed row, without reading the table schema from MySQL (see FeedArticle).
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class FeedTerm extends Term
{
    private const COLUMNS = ['id', 'name', 'description', 'slug', 'order', 'status', 'parent', 'taxonomy_id', 'created_at', 'updated_at'];

    public function attributes(): array
    {
        return self::COLUMNS;
    }
}
