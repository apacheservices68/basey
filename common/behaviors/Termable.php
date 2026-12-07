<?php
namespace common\behaviors;

use yii\base\Behavior;
use yii\base\Event;
use yii\db\ActiveRecord;
use yii\db\Exception;
use yii\db\Query;

/**
 * Class Termable
 *
 * @version 1.0
 * @author Vinh Banh <apacheservices68@gmail.com>
 * @package common\behaviors
 */
class Termable extends Behavior
{
    /**
     * @var ActiveRecord the owner of this behavior.
     */
    public $owner;
    /**
     * @var string
     */
    public $attribute = 'terms';
    /**
     * @var string
     */
    public $attributes = 'term';
    /**
     * @var string
     */
    public $findValue =  'id';

    /**
     * @var int
     */
    public $term;
    /**
     * Term array
     * @var array|string
     */
    public $terms;
    /**
     * @var string
     */
    public $data = 'data';
    /**
     * @var bool
     */
    public $removeUnusedTags = false;
    /**
     * @var string
     */
    public $relation = 'terms';
    /**
     * @var bool
     */
    public $asArray = false;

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
     * @param Event $event
     * @throws Exception
     */
    public function afterSave(Event $event)
    {
        // Get value of terms
        if($this->terms === null) {
            $this->terms  = $this->owner->{$this->attribute};
        }
        // Get value of term primary
        if($this->term === null) {
            $this->term  = $this->owner->{$this->attributes};
        }

        # 12072026 A multi-select with nothing chosen posts "" (a string), not an array; drop empty values so foreach never sees a string.
        $this->terms = array_values(array_filter((array)$this->terms, static fn ($v) => $v !== '' && $v !== null));

        if (!$this->owner->getIsNewRecord()) {
            $this->beforeDelete($event);
        }
        $relation = $this->owner->getRelation($this->relation);
        $pivot = $relation->via->from[0];
        /** @var ActiveRecord $class */
        $class = $relation->modelClass;
        $rows = [];
        $updatedTags = [];
        $currentTime = time();

        # 12072026 One row per term: data 1 = primary (gốc), 0 = secondary (phụ). The primary term used to be written twice
        # (once as 0 and once as 1) when it was also ticked in the terms list.
        $primary = (int)$this->term;
        foreach (array_unique(array_map('intval', $this->terms)) as $name) {
            if ($name === $primary) {
                continue;
            }
            $term = $class::findOne([$this->findValue => $name]);
            $updatedTags[] = $term;
            $rows[] = [$name, $this->owner->getPrimaryKey(), 0];
        }

        # 12072026 The primary term is saved even when it was not ticked in the list; no primary chosen means no primary row.
        if ($primary > 0) {
            $updatedTags[] = $class::findOne([$this->findValue => $primary]);
            $rows[] = [$primary, $this->owner->getPrimaryKey(), 1];
        }
        if (!empty($rows)) {
            $this->owner->getDb()
                ->createCommand()
                ->batchInsert($pivot, ['term_id','article_id','data'], $rows)
                ->execute();
        }

        $this->owner->populateRelation($this->relation, $updatedTags);
    }

    /**
     * @param Event $event
     */
    public function beforeDelete($event)
    {
        $relation = $this->owner->getRelation($this->relation);
        $pivot = $relation->via->from[0];
        /** @var ActiveRecord $class */
        $class = $relation->modelClass;
        $query = new Query();
        # 12062026 print_r() without true printed straight into the response; it now returns the string.
        \Yii::warning('Print parameter pivot table : '. print_r($pivot, true) , prnLog(__CLASS__,__METHOD__ , 'info'));
        \Yii::warning('Print parameter relation table : '. print_r($relation, true) , prnLog(__CLASS__,__METHOD__ , 'info'));
        \Yii::warning('Print parameter primary key : '. $this->owner->getPrimaryKey() , prnLog(__CLASS__,__METHOD__ , 'info'));
        $this->owner->getDb()
            ->createCommand()
            ->delete($pivot, [key($relation->via->link) => $this->owner->getPrimaryKey()])
            ->execute();
    }
}