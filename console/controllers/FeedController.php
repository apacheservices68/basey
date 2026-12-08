<?php

declare(strict_types=1);

namespace console\controllers;

use backend\modules\pb\models\pb\Block;
use backend\modules\pb\models\pb\DynamicPage;
use common\components\arrangement\ArrangementRepository;
use common\components\feed\FeedIndexer;
use common\components\feed\FeedJob;
use common\components\feed\FeedLane;
use common\components\feed\FeedStore;
use common\models\Article;
use common\models\KeyStorageItem;
use common\models\Term;
use common\models\WidgetMenu;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\db\ActiveRecord;
use yii\db\Expression;
use yii\db\Query;
use yii\helpers\Console;

/**
 * Operate the Redis read model. Every write goes through RabbitMQ: these commands only enqueue FeedJobs,
 * the bulk worker (`rmb-bulk/listen`) does the actual indexing.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class FeedController extends Controller
{
    /** @var string comma separated kinds to rebuild: article,term,page,block,apps,key,menu,arrangement or all */
    public $kinds = 'all';

    public function options($actionID): array
    {
        return array_merge(parent::options($actionID), $actionID === 'rebuild' ? ['kinds'] : []);
    }

    # 12062026 Enqueue a rebuild job for every row, e.g. after a bulk import or after deleteAll() (no model events).
    public function actionRebuild(): int
    {
        $wanted = $this->kinds === 'all' ? FeedIndexer::KINDS : array_map('trim', explode(',', $this->kinds));
        $total = 0;
        foreach ($wanted as $kind) {
            $ids = $this->ids($kind);
            foreach ($ids as $id) {
                $this->enqueue($kind, $id);
            }
            $total += count($ids);
            $this->stdout(sprintf("%-8s %d jobs queued\n", $kind, count($ids)), Console::FG_GREEN);
        }
        $this->stdout("Total $total jobs. They run in the bulk lane: php console/yii rmb-bulk/listen\n");
        return ExitCode::OK;
    }

    # 12062026 Queue a job that deletes every feed key of this prefix (the worker runs it, then rebuild).
    public function actionFlush(): int
    {
        $this->enqueue(FeedIndexer::KIND_FLUSH, 0);
        $this->stdout("Flush job queued.\n");
        return ExitCode::OK;
    }

    # 12062026 Read-only: how many keys of each kind exist in Redis right now.
    public function actionStatus(): int
    {
        $store = FeedStore::app();
        foreach (['art:*' => 'articles', 'card:*' => 'cards', 'l:t:*' => 'term lists', 'term:*' => 'terms', 'page:*' => 'pages', 'block:*' => 'blocks', 'ks:*' => 'key storage', 'menu:*' => 'menus', 'arr:*' => 'arrangement'] as $pattern => $label) {
            $this->stdout(sprintf("%-12s %d\n", $label, $store->countKeys($pattern)));
        }
        $this->stdout(sprintf("%-12s %s\n", 'apps', $store->getJson('apps') ? 'yes' : 'no'));
        return ExitCode::OK;
    }

    private function enqueue(string $kind, string|int $id): void
    {
        FeedLane::Bulk->push(new FeedJob(['kind' => $kind, 'id' => $id]));
    }

    /**
     * @return array<int,string|int>
     */
    private function ids(string $kind): array
    {
        return match ($kind) {
            FeedIndexer::KIND_ARTICLE => $this->column(Article::find()->where(['status' => Article::STATUS_PUBLISHED])),
            FeedIndexer::KIND_TERM => $this->column(Term::find()),
            FeedIndexer::KIND_PAGE => $this->column(DynamicPage::find()),
            FeedIndexer::KIND_BLOCK => $this->column(Block::find()),
            FeedIndexer::KIND_KEY => KeyStorageItem::find()->select('key')->column(),
            FeedIndexer::KIND_MENU => WidgetMenu::find()->select('key')->column(),
            FeedIndexer::KIND_APPS => [0],
            FeedIndexer::KIND_ARRANGEMENT => (new Query())->select(new Expression("CONCAT([[page_id]], '-', [[block_id]])"))->distinct()->from(ArrangementRepository::TABLE)->column(),
            default => throw new \InvalidArgumentException("Unknown kind: $kind"),
        };
    }

    private function column(\yii\db\ActiveQuery $query): array
    {
        /** @var ActiveRecord $class */
        $class = $query->modelClass;
        return $query->select($class::tableName() . '.id')->column();
    }
}
