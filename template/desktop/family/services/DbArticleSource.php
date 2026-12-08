<?php

declare(strict_types=1);

namespace template\desktop\family\services;

use common\components\arrangement\ArrangementRepository;
use common\models\Article;
use common\models\Term;
use yii\db\ActiveQuery;
use yii\db\Query;

/**
 * MySQL implementation (ActiveRecord, no cache). Used when the provider is db and by unit tests.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class DbArticleSource implements ArticleSource
{
    # 12062026 Lists never need the body, which is the heaviest column.
    private const LIST_COLUMNS = ['id', 'slug', 'title', 'excerpt', 'thumbnail_base_url', 'thumbnail_path', 'published_at', 'views', 'author_name'];

    public function term(int $id): ?Term
    {
        return Term::find()->where(['id' => $id, 'taxonomy_id' => ArticleFeed::TAXONOMY_ID, 'status' => Term::TERM_STATUS_ACTIVE])->one();
    }

    public function termBySlug(string $slug): ?Term
    {
        return Term::find()->where(['slug' => $slug, 'taxonomy_id' => ArticleFeed::TAXONOMY_ID, 'status' => Term::TERM_STATUS_ACTIVE])->one();
    }

    public function list(int $termId, int $limit, int $offset, string $order): array
    {
        return $this->query($termId, $order)->limit($limit)->offset($offset)->all();
    }

    public function prioritized(int $termId, int $limit): array
    {
        $priority = 'CAST(pm.[[meta_value]] AS UNSIGNED)';
        return $this->query($termId, ArticleFeed::ORDER_LATEST)
            ->innerJoin('{{%article_meta}} pm', 'pm.[[article_id]] = {{%article}}.[[id]] AND pm.[[meta_key]] = \'priority\'')
            ->andWhere(['between', new \yii\db\Expression($priority), 1, 3])
            ->orderBy([new \yii\db\Expression($priority) => SORT_ASC, '{{%article}}.[[published_at]]' => SORT_DESC])
            ->limit($limit)->all();
    }

    public function arranged(int $pageId, int $blockId): ?array
    {
        $layout = (new ArrangementRepository())->ofBlock($pageId, $blockId);
        if ($layout === null) {
            return null;
        }
        $ids = $layout ? array_merge(...array_values($layout)) : [];
        $articles = Article::find()->published()->select(array_map(static fn ($c) => "{{%article}}.[[$c]]", self::LIST_COLUMNS))
            ->andWhere(['{{%article}}.[[id]]' => $ids])->indexBy('id')->all();
        return array_map(static fn (array $picked) => array_values(array_filter(array_map(static fn (int $id) => $articles[$id] ?? null, $picked))), $layout);
    }

    public function count(int $termId): int
    {
        return (int)$this->query($termId, ArticleFeed::ORDER_LATEST)->count();
    }

    public function bySlug(string $slug): ?Article
    {
        return Article::find()->published()->andWhere(['{{%article}}.[[slug]]' => $slug])->one();
    }

    public function primaryTermId(int $articleId): int
    {
        # 12062026 article_term.data = 1 marks the primary term; fall back to any term.
        $row = (new Query())->from('{{%article_term}}')->where(['article_id' => $articleId])->orderBy(['data' => SORT_DESC])->one();
        return (int)($row['term_id'] ?? 0);
    }

    private function query(int $termId, string $order): ActiveQuery
    {
        $query = Article::find()->published()->select(array_map(static fn ($c) => "{{%article}}.[[$c]]", self::LIST_COLUMNS));
        if ($termId > 0) {
            $query->innerJoin('{{%article_term}} at', 'at.[[article_id]] = {{%article}}.[[id]]')->andWhere(['at.term_id' => $termId]);
        } else {
            $query->andWhere(['exists', (new Query())->from('{{%article_term}} at')
                ->innerJoin('{{%term}} t', 't.[[id]] = at.[[term_id]]')
                ->where('at.[[article_id]] = {{%article}}.[[id]]')->andWhere(['t.taxonomy_id' => ArticleFeed::TAXONOMY_ID])]);
        }
        return $query->orderBy($order === ArticleFeed::ORDER_VIEWS
            ? ['{{%article}}.[[views]]' => SORT_DESC, '{{%article}}.[[id]]' => SORT_DESC]
            : ['{{%article}}.[[published_at]]' => SORT_DESC, '{{%article}}.[[id]]' => SORT_DESC]);
    }
}
