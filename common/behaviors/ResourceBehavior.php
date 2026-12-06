<?php


namespace common\behaviors;


use backend\modules\resource\components\UploadLocalStorage;
use yii\base\Behavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * Class ResourceBehavior
 * @package common\behaviors
 * @version 1.0
 */
class ResourceBehavior extends Behavior
{

    public $path;

    /**
     * @return array
     */
    public function events()
    {
        return [
            ActiveRecord::EVENT_BEFORE_DELETE => 'beforeDelete'
        ];
    }

    /**
     *
     */
    public function beforeDelete()
    {
        $store = new UploadLocalStorage();
        return $store->deleteImageUpload($this->path);
    }
}