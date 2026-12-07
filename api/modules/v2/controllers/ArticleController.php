<?php

declare(strict_types=1);

namespace api\modules\v2\controllers;

use common\components\feed\FeedReader;
use common\components\resource\ResourceUrlCodec;
use yii\web\BadRequestHttpException;

/**
 * GET /v2/articles?term=<id>&limit=&offset=&order=latest|views  ->  article cards of a term.
 * GET /v2/article/<slug>                                        ->  one published article (content with full resource URLs).
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class ArticleController extends ReadController
{
    private const MAX_LIMIT = 50;

    public function actionIndex(int $term, int $limit = 10, int $offset = 0, string $order = FeedReader::ORDER_LATEST): array
    {
        in_array($order, [FeedReader::ORDER_LATEST, FeedReader::ORDER_VIEWS], true) || throw new BadRequestHttpException('Unknown order.');
        $limit = max(1, min(self::MAX_LIMIT, $limit));
        $list = $this->reader()->articles($term, $limit, max(0, $offset), $order);
        return ['term' => $term, 'limit' => $limit, 'offset' => max(0, $offset), 'total' => $list['total'], 'items' => array_map($this->card(...), $list['items'])];
    }

    public function actionView(string $slug): array
    {
        $row = $this->reader()->article($slug) ?? $this->notFound('Article');
        $html = (string)($row['content'] !== null && $row['content'] !== '' ? $row['content'] : $row['body']);
        return $this->card($row) + [
            'content' => ResourceUrlCodec::default()->expand($html),
            'description' => (string)($row['description'] ?? ''),
            'keyword' => (string)($row['keyword'] ?? ''),
            'terms' => $row['_terms'] ?? [],
            'type' => (string)($row['type'] ?? ''),
            'lang' => (string)($row['lang'] ?? ''),
        ];
    }

    # 12072026 Card shape shared by lists and details; `thumbnail` is the joined URL.
    private function card(array $row): array
    {
        return [
            'id' => (int)$row['id'], 'slug' => (string)$row['slug'], 'title' => (string)$row['title'], 'excerpt' => (string)($row['excerpt'] ?? ''),
            'thumbnail' => !empty($row['thumbnail_path']) ? rtrim((string)$row['thumbnail_base_url'], '/') . '/' . $row['thumbnail_path'] : '',
            'published_at' => (int)$row['published_at'], 'views' => (int)($row['views'] ?? 0), 'author_name' => (string)($row['author_name'] ?? ''),
            'primary_term' => (int)($row['_primary'] ?? 0), 'priority' => (int)($row['_priority'] ?? 0),
        ];
    }
}
