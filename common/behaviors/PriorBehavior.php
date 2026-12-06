<?php

namespace common\behaviors;


use backend\modules\content\config\Constant;
use common\models\ArticleTerm;
use ttc\models\objectterm\ObjectTerm;
use ttc\events\PriorEvent;
# 12062026 Unused legacy import; 'Object' is a reserved class name since PHP 7.2.
//use ttc\models\object\Object;
use yii\base\Behavior;
use yii\base\Event;
use yii\db\ActiveRecord;

/**
 * Class PriorBehavior
 * @package common\behaviors
 * @version 1.0
 * @author Vinh Banh <apacheservices68@gmail.com>
 * Anh Đô ơi , em xin phép report tuần qua đây luôn ạ , vì tuần rồi em củng không có gì làm
 * Viết docs và bàn giao ttnews cho Giang .
 * Support Hội các helpers lấy tin vnlife .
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
     * @param PriorEvent $event
     */
    public function invalidate(Event $event)
    {
        if(!isC() || $event->prior != Constant::TERM_ORDER_PRIMARY_4) return;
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