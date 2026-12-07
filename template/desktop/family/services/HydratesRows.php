<?php

declare(strict_types=1);

namespace template\desktop\family\services;

use common\models\Article;
use common\models\Term;

/**
 * Turns stored JSON rows back into Article / Term objects without touching MySQL.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
trait HydratesRows
{
    private function hydrateArticle(array $row): Article
    {
        $article = new FeedArticle();
        $article->setAttributes(array_diff_key($row, array_flip(['_terms', '_primary', '_priority'])), false);
        $article->setIsNewRecord(false);
        return $article;
    }

    private function hydrateTerm(?array $row): ?Term
    {
        if (!$row || (int)($row['taxonomy_id'] ?? 0) !== ArticleFeed::TAXONOMY_ID) {
            return null;
        }
        $term = new FeedTerm();
        $term->setAttributes($row, false);
        $term->setIsNewRecord(false);
        return $term;
    }
}
