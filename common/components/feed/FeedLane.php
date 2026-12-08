<?php

declare(strict_types=1);

namespace common\components\feed;

use Yii;

/**
 * The RabbitMQ queues of the feed, split by urgency so heavy work never delays an editor.
 * The value of a case is the id of its queue component.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
enum FeedLane: string
{
    case Content = 'rmb';
    case Layout = 'rmbLayout';
    case Bulk = 'rmbBulk';

    # 12082026 The console app (imports, seeders, hit flush, the worker's own fan-out) sets params['feed.bulk'].
    public static function for(string $kind): self
    {
        return match (true) {
            !empty(Yii::$app->params['feed.bulk']), $kind === FeedIndexer::KIND_FLUSH => self::Bulk,
            $kind === FeedIndexer::KIND_ARTICLE => self::Content,
            default => self::Layout,
        };
    }

    public function push(object $job): void
    {
        Yii::$app->get($this->value)->push($job);
    }
}
