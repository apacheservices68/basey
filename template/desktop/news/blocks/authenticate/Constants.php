<?php

namespace template\desktop\news\blocks\authenticate;


use backend\modules\content\config\Constant;
use common\models\Term;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;
use yii\helpers\FileHelper;

class Constants
{
    /**
     * Constants list order
     */
    const LIST_ORDER_1 = 'list_order_1';
    const LIST_ORDER_2 = 'list_order_2';
    const LIST_ORDER_3 = 'list_order_3';

    /**
     * Constant Choices
     *
     */

    const CHOICE_HOME_PAGE = 'homepage';
    const CHOICE_CATEGORY = 'category';
    const CHOICE_DETAIL = 'detail';
    const CHOICE_VIDEO = 'video';

    const DATA_SOURCE_AUTO = 0;
    const DATA_SOURCE_MANUAL = 1;

    const PRIOR_DEFAULT     = 0;
    const PRIOR_ONE         = 1;
    const PRIOR_TWO         = 2;
    const PRIOR_THREE       = 3;
    const PRIOR_FOUR        = 4;
    const PRIOR_MSV         = 100;

    /**
     * @return array
     */
    public static function getChoices()
    {
        return array(
            self::CHOICE_HOME_PAGE => t('frontend', 'Home'),
            self::CHOICE_CATEGORY  => t('frontend', 'Category'),
            self::CHOICE_DETAIL    => t('frontend', 'Detail'),
            self::CHOICE_VIDEO     => t('frontend', 'Video'),
        );
    }

    public static function getViews()
    {
        $result = ['-1' => t('page_block','Select Views')];
        $list = FileHelper::findFiles(\Yii::getAlias('@template/desktop/news/blocks/featured/views'));
        foreach($list as $k => $v){
            preg_match('/(.*\/)(.*)$/', $v, $output_array);
            $result[$output_array[2]] = $output_array[2];
        }
        return $result;
    }

    /**
     * @return array
     */
    public static function getPriors(){
        return [
            -1 => t('page_block','Select'),
            self::PRIOR_DEFAULT => t('page_block' ,'Default Latest') ,
            self::PRIOR_ONE => t('page_block' ,'Prior One') ,
            self::PRIOR_TWO => t('page_block' ,'Prior Two') ,
            self::PRIOR_THREE => t('page_block' ,'Prior Three') ,
            self::PRIOR_FOUR => t('page_block' ,'Prior Four') ,
            self::PRIOR_MSV => t('page_block' ,'Most view') ,
        ];
    }

    /**
     * @return array|ActiveRecord[]
     */
    public static function getTerms()
    {
        $data = Term::find()->where(['taxonomy_id' => 1])->asArray()->all();
        $result = [-1 => t('page_block','Select Term')];
        foreach($data as $k => $v){
            $result[$v['id']] = $v['name'];
        }
        return $result;
    }

    /**
     * Data source type
     * @return array
     */
    public static function getDataSources()
    {
        return [
            self::DATA_SOURCE_AUTO   => t('page_block', 'Auto Latest'),
            self::DATA_SOURCE_MANUAL => t('page_block', 'Manual Set'),
        ];
    }

    /**
     * @return array
     */
    public static function getDisplayType()
    {
        $results = [];
        $choices = array_keys(static::getChoices());
        foreach ($choices as $choice) {
            $results[$choice] = [
                $choice => t('frontend', 'Default ' . ucfirst($choice))
            ];
        }
        return $results;
    }

    /**
     * @return array
     */
    public static function getDisplayOrderDetail()
    {
        return [
            Constant::DISPLAY_ORDER_LEVEL_1 => t('frontend', 'Priority 1'),
            Constant::DISPLAY_ORDER_LEVEL_2 => t('frontend', 'Priority 2'),
        ];
    }
}