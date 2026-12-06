<?php
namespace common\behaviors;

use console\modules\v1\job\WorkerJob;
use yii\base\Behavior;
use yii\base\Event;
use yii\db\ActiveRecord;
use yii\queue\ErrorEvent;
use yii\queue\ExecEvent;
use yii\queue\PushEvent;
use yii\queue\Queue;

/**
 * Class CacheableBehavior
 *
 * @version 1.0
 * @author Banh Vinh <apacheservices68@gmail.com>
 * @package common\behaviors
 */
class CacheableBehavior extends Behavior
{
    /**
     * @var ActiveRecord the owner of this behavior.
     */
    public $owner;

    /**
     * @inheritdoc
     */
    public function events()
    {
        return [
            ActiveRecord::EVENT_AFTER_INSERT => 'afterSave',
            ActiveRecord::EVENT_AFTER_UPDATE => 'afterSave',
            ActiveRecord::EVENT_BEFORE_DELETE => 'beforeDelete',
        ];
    }

    /**
     * They need two element
     * Remove : list of member need to be remove
     * Add : list of member need to be add
     *
     * */
    public function afterSave(Event $event)
    {
        $params = [
            'id' => $this->owner->id,
            'slug' => $this->owner->slug,
            'published' => $this->owner->published_at
        ];
        z()->rmb->on(Queue::EVENT_BEFORE_PUSH, function (PushEvent $event) {
            if ($event->job instanceof WorkerJob) {
                $event->ttr = 300;
            }
        });
        $queue = z()->rmb->push(new WorkerJob($params));
        z()->rmb->on(Queue::EVENT_AFTER_ERROR, function (ExecEvent $event) {
            if ($event->job instanceof WorkerJob) {
                $event->retry = true;
            }
        });
        \Yii::warning('Queue id '. $queue , '----------test-----------');
    }
}