<?php

declare(strict_types=1);

namespace console\controllers;

use common\components\feed\FeedIndexer;
use common\components\feed\FeedJob;
use common\components\feed\FeedLane;
use common\components\feed\FeedStore;
use common\components\feed\RebuildBatchJob;
use yii\console\Controller;
use yii\console\ExitCode;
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

    # 12082026 Queues only the first step; the bulk worker walks the ids batch by batch (RebuildBatchJob).
    public function actionRebuild(): int
    {
        $kinds = $this->wantedKinds();
        FeedLane::Bulk->push(new RebuildBatchJob(['kinds' => $kinds]));
        $this->stdout('Rebuild queued: ' . implode(', ', $kinds) . "\n", Console::FG_GREEN);
        $this->stdout("It runs in the bulk lane: php console/yii rmb-bulk/listen\n");
        return ExitCode::OK;
    }

    /**
     * @return string[]
     * @throws \InvalidArgumentException on an unknown kind
     */
    private function wantedKinds(): array
    {
        $wanted = $this->kinds === 'all' ? FeedIndexer::KINDS : array_map('trim', explode(',', $this->kinds));
        $unknown = array_diff($wanted, FeedIndexer::KINDS);
        if ($unknown) {
            throw new \InvalidArgumentException('Unknown kind: ' . implode(', ', $unknown));
        }
        return array_values($wanted);
    }

    # 12062026 Queue a job that deletes every feed key of this prefix (the worker runs it, then rebuild).
    public function actionFlush(): int
    {
        FeedLane::Bulk->push(new FeedJob(['kind' => FeedIndexer::KIND_FLUSH, 'id' => 0]));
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
}
