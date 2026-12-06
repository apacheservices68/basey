<?php

declare(strict_types=1);

namespace template\desktop\family\services;

use common\models\Article;
use common\models\Term;
use yii\db\ActiveQuery;
use yii\helpers\Url;

/**
 * Reads articles straight from MySQL through ActiveRecord (no cache on purpose).
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class ArticleFeed
{
    public const ORDER_LATEST = 'latest';
    public const ORDER_VIEWS = 'views';

    # 12062026 Terms of this site live in their own taxonomy, so "all articles" never mixes in other sites' data.
    public const TAXONOMY_ID = 2;

    # 12062026 Lists never need the body, which is the heaviest column.
    private const LIST_COLUMNS = ['id', 'slug', 'title', 'excerpt', 'thumbnail_base_url', 'thumbnail_path', 'published_at', 'views'];

    public function term(int $id): ?Term
    {
        return Term::find()->where(['id' => $id, 'taxonomy_id' => self::TAXONOMY_ID, 'status' => Term::TERM_STATUS_ACTIVE])->one();
    }

    public function termBySlug(string $slug): ?Term
    {
        return Term::find()->where(['slug' => $slug, 'taxonomy_id' => self::TAXONOMY_ID, 'status' => Term::TERM_STATUS_ACTIVE])->one();
    }

    /**
     * @return Article[]
     */
    public function list(int $termId = 0, int $limit = 10, int $offset = 0, string $order = self::ORDER_LATEST): array
    {
        return $this->query($termId, $order)->limit($limit)->offset($offset)->all();
    }

    public function count(int $termId = 0): int
    {
        return (int)$this->query($termId, self::ORDER_LATEST)->count();
    }

    public function bySlug(string $slug): ?Article
    {
        return Article::find()->published()->andWhere(['{{%article}}.[[slug]]' => $slug])->one();
    }

    /**
     * Articles sharing the primary term of $article.
     *
     * @return Article[]
     */
    public function related(Article $article, int $limit = 6): array
    {
        $termId = $this->primaryTermId($article->id);
        return $this->query($termId, self::ORDER_LATEST)
            ->andWhere(['<>', '{{%article}}.[[id]]', $article->id])
            ->limit($limit)->all();
    }

    public function primaryTerm(int $articleId): ?Term
    {
        $id = $this->primaryTermId($articleId);
        return $id ? $this->term($id) : null;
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

    private function primaryTermId(int $articleId): int
    {
        # 12062026 article_term.data = 1 marks the primary term; fall back to any term.
        $row = (new \yii\db\Query())->from('{{%article_term}}')->where(['article_id' => $articleId])
            ->orderBy(['data' => SORT_DESC])->one();
        return (int)($row['term_id'] ?? 0);
    }

    private function query(int $termId, string $order): ActiveQuery
    {
        $query = Article::find()->published()->select(array_map(static fn ($c) => "{{%article}}.[[$c]]", self::LIST_COLUMNS));
        if ($termId > 0) {
            $query->innerJoin('{{%article_term}} at', 'at.[[article_id]] = {{%article}}.[[id]]')->andWhere(['at.term_id' => $termId]);
        } else {
            $query->andWhere(['exists', (new \yii\db\Query())->from('{{%article_term}} at')
                ->innerJoin('{{%term}} t', 't.[[id]] = at.[[term_id]]')
                ->where('at.[[article_id]] = {{%article}}.[[id]]')->andWhere(['t.taxonomy_id' => self::TAXONOMY_ID])]);
        }
        return $query->orderBy($order === self::ORDER_VIEWS
            ? ['{{%article}}.[[views]]' => SORT_DESC, '{{%article}}.[[id]]' => SORT_DESC]
            : ['{{%article}}.[[published_at]]' => SORT_DESC, '{{%article}}.[[id]]' => SORT_DESC]);
    }
}
