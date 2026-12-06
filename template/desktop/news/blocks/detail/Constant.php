<?php


namespace template\desktop\news\blocks\detail;


use yii\helpers\FileHelper;

class Constant
{
    public static function getViews(){
        $result = ['-1' => t('page_block','Select Views')];
        $list = FileHelper::findFiles(\Yii::getAlias('@template/desktop/news/blocks/detail/views'));
        foreach($list as $k => $v){
            preg_match('/(.*\/)(.*)$/', $v, $output_array);
            $result[$output_array[2]] = $output_array[2];
        }
        return $result;
    }
}