<?php

namespace backend\modules\content\behaviors;


use backend\modules\content\config\Constant;
use common\models\ArticleTerm;
use backend\modules\content\events\PriorEvent;
use common\models\Article;
use yii\base\Behavior;
use yii\base\Event;
use yii\db\ActiveRecord;

/**
 * Class PriorBehavior
 * @package common\behaviors
 * @version 1.0
 * @author Vinh Banh <apacheservices68@gmail.com>
 */
class PriorBehavior extends Behavior
{
    /**
     * Get events list.
     * @return array
     */
    public function events()
    {
        return [
            ArticleTerm::EVENT_PRIOR_AFTER_SAVE => 'invalidate'
        ];
    }


    /**
     * @param Event $event
     */
    public function invalidate(Event $event)
    {
//        if(!isC() || $event->prior != \backend\modules\content\config\Constant::TERM_ORDER_PRIMARY_4) return;
        if($event->prior != \backend\modules\content\config\Constant::TERM_ORDER_PRIMARY_4) return;
        $object_terms = \common\models\ArticleTerm::find()->where(['data' => $event->prior , 'term_id' => $event->tid])->all();
        if(count($object_terms) > 1){
            foreach($object_terms as $term){
                if((int)$term->object_id !== (int)$event->id){
                    $term->data = 0;
                    $term->save(false);
                }
            }
        }
    }
}