<?php

declare(strict_types=1);

namespace template\desktop\family\services;

use common\components\feed\FeedConnections;
use common\components\feed\FeedStore;
use common\components\feed\LayoutProvider;
use common\models\Article;
use common\models\Term;
use Yii;
use yii\helpers\Url;

/**
 * Article and term reads for the afamily site. The source (db, redis, s3 or elasticsearch) is chosen per layout in
 * Key-Value Storage; see LayoutProvider.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class ArticleFeed
{
    public const ORDER_LATEST = 'latest';
    public const ORDER_VIEWS = 'views';

    # 12062026 Terms of this site live in their own taxonomy, so "all articles" never mixes in other sites' data.
    public const TAXONOMY_ID = 2;

    # 12062026 Layout id used to look up the data provider setting.
    public const LAYOUT = 'family';

    private readonly ArticleSource $source;

    public function __construct(?ArticleSource $source = null)
    {
        $this->source = $source ?? self::defaultSource();
    }

    # 12062026 The provider comes only from Key-Value Storage `layout.family.data_provider` (default db).
    public static function defaultSource(): ArticleSource
    {
        $provider = LayoutProvider::driverFor(self::LAYOUT);
        if (Yii::$app instanceof \yii\web\Application) {
            Yii::$app->response->headers->set('X-Data-Provider', $provider);
        }
        # 12062026 Exactly one backend answers; an empty or unreachable feed shows empty data, never another source.
        return match ($provider) {
            LayoutProvider::REDIS => new RedisArticleSource(FeedStore::app()),
            LayoutProvider::S3 => new S3ArticleSource(FeedConnections::s3()),
            LayoutProvider::ELASTICSEARCH => new ElasticArticleSource(FeedConnections::elastic()),
            default => new DbArticleSource(),
        };
    }

    public function term(int $id): ?Term
    {
        return $this->source->term($id);
    }

    public function termBySlug(string $slug): ?Term
    {
        return $this->source->termBySlug($slug);
    }

    /**
     * @return Article[]
     */
    public function list(int $termId = 0, int $limit = 10, int $offset = 0, string $order = self::ORDER_LATEST): array
    {
        return $this->source->list($termId, $limit, $offset, $order);
    }

    /**
     * Newest articles of the priority list first (priority 1 leads), padded with the latest ones, no duplicates.
     *
     * @return Article[]
     */
    public function highlighted(int $termId = 0, int $limit = 5): array
    {
        $items = $this->source->prioritized($termId, $limit);
        if (count($items) < $limit) {
            $seen = array_map(static fn (Article $a) => (int)$a->id, $items);
            $fill = $this->source->list($termId, $limit + count($seen), 0, self::ORDER_LATEST);
            $fill = array_filter($fill, static fn (Article $a) => !in_array((int)$a->id, $seen, true));
            $items = array_merge($items, array_slice(array_values($fill), 0, $limit - count($items)));
        }
        return $items;
    }

    /**
     * @return array<int,Article[]>|null
     */
    public function arranged(int $pageId, int $blockId): ?array
    {
        return $this->source->arranged($pageId, $blockId);
    }

    public function count(int $termId = 0): int
    {
        return $this->source->count($termId);
    }

    public function bySlug(string $slug): ?Article
    {
        return $this->source->bySlug($slug);
    }

    /**
     * Articles sharing the primary term of $article.
     *
     * @return Article[]
     */
    public function related(Article $article, int $limit = 6): array
    {
        $items = $this->source->list($this->source->primaryTermId((int)$article->id), $limit + 1, 0, self::ORDER_LATEST);
        $items = array_values(array_filter($items, static fn (Article $a) => (int)$a->id !== (int)$article->id));
        return array_slice($items, 0, $limit);
    }

    public function primaryTerm(int $articleId): ?Term
    {
        $id = $this->source->primaryTermId($articleId);
        return $id ? $this->source->term($id) : null;
    }

    public static function articleUrl(Article $article): string
    {
        return Url::to(['/view/index', 'slug' => $article->slug]);
    }

    public static function termUrl(Term $term): string
    {
        return Url::to(['/page/view', 'slug' => $term->slug]);
    }

    public static function thumbnail(Article $article): string
    {
        return $article->thumbnail_path ? rtrim((string)$article->thumbnail_base_url, '/') . '/' . $article->thumbnail_path : '';
    }
}
