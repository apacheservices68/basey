<?php
namespace common\behaviors;

use common\components\article\TermPriorityLevels;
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
     * Priority inside each term, posted as termPriority[termId] = 0..N. Null = keep what is stored.
     * @var array<int|string,int|string>|null
     */
    public $termPriority;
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
        # 12072026 Nothing about terms was submitted (console, API, a plain field update): leave the stored rows alone.
        if ($this->terms === null && $this->term === null) {
            return;
        }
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

        $relation = $this->owner->getRelation($this->relation);
        $pivot = $relation->via->from[0];
        # 12072026 The rows are rewritten below, so read the stored priorities first to keep the ones not submitted.
        $stored = $this->storedPriorities($pivot);
        if (!$this->owner->getIsNewRecord()) {
            $this->beforeDelete($event);
        }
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
            $rows[] = [$name, $this->owner->getPrimaryKey(), 0, $this->priorityFor($name, $stored)];
        }

        # 12072026 The primary term is saved even when it was not ticked in the list; no primary chosen means no primary row.
        if ($primary > 0) {
            $updatedTags[] = $class::findOne([$this->findValue => $primary]);
            $rows[] = [$primary, $this->owner->getPrimaryKey(), 1, $this->priorityFor($primary, $stored)];
        }
        if (!empty($rows)) {
            $this->owner->getDb()
                ->createCommand()
                ->batchInsert($pivot, ['term_id', 'article_id', 'data', 'priority'], $rows)
                ->execute();
        }

        $this->owner->populateRelation($this->relation, $updatedTags);
    }

    # 12072026 Submitted priority wins, then the stored one, then normal; always clamped to the site levels.
    private function priorityFor(int $termId, array $stored): int
    {
        $given = is_array($this->termPriority) ? $this->termPriority : [];
        return TermPriorityLevels::app()->clamp($given[$termId] ?? $stored[$termId] ?? TermPriorityLevels::NORMAL);
    }

    /**
     * @return array<int,int> term_id => priority currently stored for the owner
     */
    private function storedPriorities(string $pivot): array
    {
        $rows = (new Query())->select(['term_id', 'priority'])->from($pivot)
            ->where(['article_id' => $this->owner->getPrimaryKey()])->all($this->owner->getDb());
        return array_column($rows, 'priority', 'term_id');
    }

    /**
     * What the article form shows: every chosen term id, the primary term id and the priority of each term.
     * After a failed submit the posted values are shown again; otherwise the stored rows are.
     *
     * @return array{terms:int[],primary:int,priorities:array<int,int>}
     */
    public function termFormState(): array
    {
        $submitted = $this->terms !== null || $this->term !== null;
        $state = $submitted ? $this->submittedState() : $this->storedState();
        $state['terms'] = array_values(array_unique($state['terms']));
        return $state;
    }

    private function submittedState(): array
    {
        $primary = (int)$this->term;
        $terms = array_map('intval', array_filter((array)$this->terms, static fn ($v) => $v !== '' && $v !== null));
        $primary > 0 && $terms[] = $primary;
        $priorities = [];
        foreach ((array)$this->termPriority as $termId => $value) {
            $priorities[(int)$termId] = TermPriorityLevels::app()->clamp($value);
        }
        return ['terms' => $terms, 'primary' => $primary, 'priorities' => $priorities];
    }

    private function storedState(): array
    {
        $state = ['terms' => [], 'primary' => 0, 'priorities' => []];
        if ($this->owner->getIsNewRecord()) {
            return $state;
        }
        $rows = (new Query())->select(['term_id', 'data', 'priority'])->from('{{%article_term}}')
            ->where(['article_id' => $this->owner->getPrimaryKey()])->all($this->owner->getDb());
        foreach ($rows as $row) {
            $state['terms'][] = (int)$row['term_id'];
            $state['priorities'][(int)$row['term_id']] = (int)$row['priority'];
            (int)$row['data'] === 1 && $state['primary'] = (int)$row['term_id'];
        }
        return $state;
    }

    /**
     * Form-level rules for the posted terms: a primary term is required once any term is chosen, and every
     * posted priority must be a whole number inside the site levels.
     *
     * @return array<string,string> attribute => message, empty when valid or when no term data was posted
     */
    public function termInputErrors(): array
    {
        if ($this->terms === null && $this->term === null) {
            return [];
        }
        $errors = [];
        $chosen = array_filter((array)$this->terms, static fn ($v) => $v !== '' && $v !== null);
        if ((int)$this->term === 0 && $chosen !== []) {
            $errors['term'] = t('backend', 'Choose the primary term of this article.');
        }
        $levels = TermPriorityLevels::app();
        foreach ((array)$this->termPriority as $value) {
            if (!$levels->isValid($value)) {
                $errors['termPriority'] = t('backend', 'Priority must be a whole number from 0 to {max}.', ['max' => $levels->max()]);
                break;
            }
        }
        return $errors;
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