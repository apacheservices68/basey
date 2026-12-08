<?php

declare(strict_types=1);

namespace console\controllers;

use common\components\feed\FeedIndexer;
use common\components\feed\FeedPublisher;
use common\components\hit\AmqpHitSink;
use common\components\hit\HitFlusher;
use common\components\hit\HitStore;
use PhpAmqpLib\Message\AMQPMessage;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;

/**
 * Hit counter workers: `hit/listen` (queue -> Redis) and `hit/flush` (Redis -> article.views, run every 30 minutes).
 *
 * @author Banh Vinh
 */
class HitController extends Controller
{
    /** @var int how many past days (today included) `hit/flush` scans */
    public $days = 2;

    public function options($actionID): array
    {
        return array_merge(parent::options($actionID), $actionID === 'flush' ? ['days'] : []);
    }

    public function actionListen(): int
    {
        $store = $this->store();
        $sink = new AmqpHitSink();
        $channel = $sink->channel();
        $channel->basic_qos(0, 100, false);
        $channel->basic_consume(AmqpHitSink::queueName(), '', false, false, false, false, function (AMQPMessage $message) use ($store): void {
            $this->handle($store, $message);
        });
        $this->stdout('Listening on ' . AmqpHitSink::queueName() . "\n");
        while ($channel->is_consuming()) {
            $channel->wait();
        }
        return ExitCode::OK;
    }

    # 12072026 A bad message is dropped (ack) so it never loops; a Redis failure requeues it.
    private function handle(HitStore $store, AMQPMessage $message): void
    {
        $data = json_decode($message->getBody(), true);
        if (!is_array($data) || (int)($data['a'] ?? 0) <= 0 || !is_string($data['v'] ?? null)) {
            $message->ack();
            return;
        }
        try {
            $store->record((int)$data['a'], $data['v'], (int)($data['t'] ?? time()));
            $message->ack();
        } catch (\Throwable $e) {
            Yii::error($e->getMessage(), __METHOD__);
            $message->nack(true);
        }
    }

    public function actionFlush(): int
    {
        $result = (new HitFlusher($this->store()))->flush(HitFlusher::recentDates((int)$this->days));
        $this->stdout("Flushed {$result['hits']} hits into {$result['articles']} articles.\n");
        # 12082026 Also without new hits: the 7-day window moves on every day. Queued after the article jobs above.
        FeedPublisher::push(FeedIndexer::KIND_TRENDING);
        return ExitCode::OK;
    }

    # 12072026 Loop for the docker service; production uses a real cron / scheduler on `hit/flush`.
    public function actionFlushLoop(int $seconds = 1800): int
    {
        while (true) {
            $this->actionFlush();
            sleep(max(10, $seconds));
        }
    }

    public function actionStatus(): int
    {
        $store = $this->store();
        foreach (HitFlusher::recentDates(3) as $date) {
            $totals = $store->hash($store->dayKey($date));
            $done = $store->hash($store->flushedKey($date));
            $this->stdout(sprintf("%s  articles %d  hits %d  not flushed %d\n", $date, count($totals), array_sum($totals), array_sum($totals) - array_sum($done)));
        }
        return ExitCode::OK;
    }

    private function store(): HitStore
    {
        return new HitStore(Yii::$app->get('hitRedis'));
    }
}
