<?php

declare(strict_types=1);

namespace common\behaviors;

use common\components\feed\FeedPublisher;
use yii\base\Behavior;
use yii\db\ActiveRecord;

/**
 * Queues a feed rebuild whenever the owner is inserted, updated or deleted.
 * A deleted row is handled by the job itself: it finds nothing and removes the entity from Redis.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class FeedSyncBehavior extends Behavior
{
    public string $kind = '';
    # 12062026 Attribute holding the id to rebuild (a block placement rebuilds its page, so it is configurable).
    public string $idAttribute = 'id';
    # 12062026 Singletons (apps list) have no id.
    public bool $singleton = false;

    public function events(): array
    {
        return [
            ActiveRecord::EVENT_AFTER_INSERT => 'queue',
            ActiveRecord::EVENT_AFTER_UPDATE => 'queue',
            ActiveRecord::EVENT_AFTER_DELETE => 'queue',
        ];
    }

    public function queue(): void
    {
        FeedPublisher::push($this->kind, $this->singleton ? 0 : (string)$this->owner->{$this->idAttribute});
    }
}
