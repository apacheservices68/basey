<?php
namespace backend\modules\content\events;

/**
 * Created by PhpStorm.
 * @author Vinh Banh <apacheservices68@gmail.com>
 * @version 1.0
 * @package Priority 4
 */


class PriorEvent extends \yii\base\Event
{
    public $id;

    public $tid;

    public $prior;

    public $new;
}