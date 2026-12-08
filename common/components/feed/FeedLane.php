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
        $bulk = !empty(Yii::$app->params['feed.bulk']) || $kind === FeedIndexer::KIND_FLUSH;
        return $bulk ? self::Bulk : self::urgent($kind);
    }

    # 12082026 The lane someone is waiting on, also when a console command asks for one entity.
    public static function urgent(string $kind): self
    {
        return $kind === FeedIndexer::KIND_ARTICLE ? self::Content : self::Layout;
    }

    public function push(object $job): void
    {
        Yii::$app->get($this->value)->push($job);
    }
}
