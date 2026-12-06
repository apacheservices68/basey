<?php


namespace api\modules\v1\resources;


use common\models\FileStorageItem;

class FileStorage extends FileStorageItem
{
    public function fields()
    {
        $fields = parent::fields();

        // remove fields that contain sensitive information

        $url  = $this->base_url .'/'. $this->path;
        $thumb  = $url ;
        $fields['url'] = function($model) use ($url) {
            return $url;
        };
        $fields['thumb'] = function($model) use ($url) {
            return $url;
        };
        $fields['type'] = function($model){
            $tmp = explode('/', $model->type);
            return $tmp[0];
        };
        $fields['tag'] = function($model){
            return '';
        };
//        $fields['thumb'] = $thumb;

        unset($fields['upload_ip'], $fields['created_at'], $fields['size'],$fields['component'],$fields['base_url'],$fields['path']);

        return $fields;
    }
}