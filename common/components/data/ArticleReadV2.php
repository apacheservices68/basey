<?php

declare(strict_types=1);

namespace common\components\data;

use common\components\arrangement\ArrangementRepository;
use common\models\Article;
use common\models\Term;
use common\models\WidgetMenu;
use Yii;
use yii\db\ActiveQuery;
use yii\db\Expression;
use yii\db\Query;

/**
 * V2 article reads of DbLayer (MySQL). Same method names and array shapes as RedisArticleReadV2.
 *
 * # 12092026 Sibling of the V1 lists, which still query the removed Object model.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
trait ArticleReadV2
{
    # 12092026 Lists never need the body, which is the heaviest column.
    private const LIST_COLUMNS_V2 = ['id', 'slug', 'title', 'excerpt', 'thumbnail_base_url', 'thumbnail_path', 'published_at', 'views', 'author_name'];

    /**
     * @param int $termId 0 = every term of the taxonomy
     * @return list<array>
     */
    public function getListByTermV2(int $taxonomyId, int $termId, int $limit, int $offset = 0, string $order = DataProvider::ORDER_LATEST): array
    {
        return $this->listQueryV2($taxonomyId, $termId, $order)->limit($limit)->offset($offset)->asArray()->all();
    }

    /**
     * @return list<array> articles with priority 1..3, 1 first, newest first inside a priority
     */
    public function getListByPriorV2(int $taxonomyId, int $termId, int $limit): array
    {
        $priority = new Expression('CAST(pm.[[meta_value]] AS UNSIGNED)');
        return $this->listQueryV2($taxonomyId, $termId, DataProvider::ORDER_LATEST)
            ->innerJoin('{{%article_meta}} pm', 'pm.[[article_id]] = {{%article}}.[[id]] AND pm.[[meta_key]] = \'priority\'')
            ->andWhere(['between', $priority, 1, 3])
            ->orderBy([(string)$priority => SORT_ASC, '{{%article}}.[[published_at]]' => SORT_DESC])
            ->limit($limit)->asArray()->all();
    }

    public function countByTermV2(int $taxonomyId, int $termId): int
    {
        return (int)$this->listQueryV2($taxonomyId, $termId, DataProvider::ORDER_LATEST)->count();
    }

    public function getTermByIdV2(int $taxonomyId, int $id): ?array
    {
        return Term::find()->where(['id' => $id, 'taxonomy_id' => $taxonomyId, 'status' => Term::TERM_STATUS_ACTIVE])->asArray()->one();
    }

    public function getObjectDetailBySlugV2(string $slug): ?array
    {
        return Article::find()->published()->andWhere(['{{%article}}.[[slug]]' => $slug])->asArray()->one();
    }

    public function getPrimaryTermIdV2(int $articleId): int
    {
        # 12092026 article_term.data = 1 marks the primary term; fall back to any term.
        $row = (new Query())->from('{{%article_term}}')->where(['article_id' => $articleId])->orderBy(['data' => SORT_DESC])->one();
        return (int)($row['term_id'] ?? 0);
    }

    /**
     * Hand-picked articles of a block on a page, published ones only.
     *
     * @return array<int,list<array>>|null position => articles in order, null = not arranged
     */
    public function getArrangementV2(int $pageId, int $blockId): ?array
    {
        $layout = (new ArrangementRepository())->ofBlock($pageId, $blockId);
        if ($layout === null) {
            return null;
        }
        $ids = $layout ? array_merge(...array_values($layout)) : [];
        $rows = Article::find()->published()->select($this->listColumnsV2())->andWhere(['{{%article}}.[[id]]' => $ids])->indexBy('id')->asArray()->all();
        return array_map(static fn (array $picked): array => array_values(array_filter(array_map(static fn (int $id) => $rows[$id] ?? null, $picked))), $layout);
    }

    /**
     * @return array|null menu items, null when the menu does not exist
     */
    public function getMenuItemsV2(string $key): ?array
    {
        # 12092026 Same cache entry as common\widgets\DbMenu, so the backend invalidates both.
        $items = Yii::$app->cache->get([WidgetMenu::class, $key]);
        if ($items !== false) {
            return $items;
        }
        $model = WidgetMenu::findOne(['key' => $key, 'status' => WidgetMenu::STATUS_ACTIVE]);
        if ($model === null) {
            return null;
        }
        $items = json_decode($model->items, true);
        Yii::$app->cache->set([WidgetMenu::class, $key], $items, 60 * 60 * 24);
        return $items;
    }

    private function listColumnsV2(): array
    {
        return array_map(static fn (string $c): string => "{{%article}}.[[$c]]", self::LIST_COLUMNS_V2);
    }

    private function listQueryV2(int $taxonomyId, int $termId, string $order): ActiveQuery
    {
        $query = Article::find()->published()->select($this->listColumnsV2());
        if ($termId > 0) {
            $query->innerJoin('{{%article_term}} at', 'at.[[article_id]] = {{%article}}.[[id]]')->andWhere(['at.term_id' => $termId]);
        } else {
            $query->andWhere(['exists', (new Query())->from('{{%article_term}} at')
                ->innerJoin('{{%term}} t', 't.[[id]] = at.[[term_id]]')
                ->where('at.[[article_id]] = {{%article}}.[[id]]')->andWhere(['t.taxonomy_id' => $taxonomyId])]);
        }
        return $query->orderBy($order === DataProvider::ORDER_VIEWS
            ? ['{{%article}}.[[views]]' => SORT_DESC, '{{%article}}.[[id]]' => SORT_DESC]
            : ['{{%article}}.[[published_at]]' => SORT_DESC, '{{%article}}.[[id]]' => SORT_DESC]);
    }
}
