<?php

declare(strict_types=1);

namespace common\components\feed;

use backend\modules\pb\models\pb\Block;
use backend\modules\pb\models\pb\DynamicPage;
use common\components\arrangement\ArrangementRepository;
use common\models\Article;
use common\models\KeyStorageItem;
use common\models\Tag;
use common\models\Term;
use common\models\WidgetMenu;
use yii\db\Expression;
use yii\db\Query;

/**
 * The ids a rebuild has to visit, read from MySQL one page at a time.
 *
 * # 12082026 Pages by "greater than the last id", not OFFSET: constant cost and no row skipped when data changes.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class FeedSource
{
    /**
     * @param string|int|null $after last id of the previous page, null for the first one
     * @return array<int,string|int> ascending
     * @throws \InvalidArgumentException on an unknown kind
     */
    public function ids(string $kind, string|int|null $after, int $limit): array
    {
        return match ($kind) {
            FeedIndexer::KIND_ARTICLE => $this->page(Article::find()->where(['status' => Article::STATUS_PUBLISHED]), Article::tableName() . '.id', $after, $limit),
            FeedIndexer::KIND_TERM => $this->page(Term::find(), Term::tableName() . '.id', $after, $limit),
            FeedIndexer::KIND_PAGE => $this->page(DynamicPage::find(), DynamicPage::tableName() . '.id', $after, $limit),
            FeedIndexer::KIND_BLOCK => $this->page(Block::find(), Block::tableName() . '.id', $after, $limit),
            FeedIndexer::KIND_KEY => $this->page(KeyStorageItem::find(), 'key', $after, $limit),
            FeedIndexer::KIND_MENU => $this->page(WidgetMenu::find(), 'key', $after, $limit),
            FeedIndexer::KIND_TAG => $this->page(Tag::find(), Tag::tableName() . '.id', $after, $limit),
            FeedIndexer::KIND_APPS, FeedIndexer::KIND_TRENDING => $after === null ? [0] : [],
            FeedIndexer::KIND_ARRANGEMENT => $this->arrangements($after, $limit),
            default => throw new \InvalidArgumentException("Unknown kind: $kind"),
        };
    }

    private function page(Query $query, string $column, string|int|null $after, int $limit): array
    {
        $after === null || $query->andWhere(['>', $column, $after]);
        return $query->select($column)->orderBy([$column => SORT_ASC])->limit($limit)->column();
    }

    private function arrangements(string|int|null $after, int $limit): array
    {
        $id = "CONCAT([[page_id]], '-', [[block_id]])";
        $query = (new Query())->select(['id' => new Expression($id)])->distinct()->from(ArrangementRepository::TABLE);
        $after === null || $query->where(new Expression("$id > :after", [':after' => $after]));
        return $query->orderBy(['id' => SORT_ASC])->limit($limit)->column();
    }
}
