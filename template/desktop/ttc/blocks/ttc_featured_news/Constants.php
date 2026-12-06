<?php
/**
 * @author quocdaijr
 * @time 08:10, 11/03/2019
 * @package template\desktop\ttc\ttc_featured_news
 * @version 1.0
 */

namespace template\desktop\ttc\blocks\ttc_featured_news;


use common\components\constants\object\Constant;

class Constants
{
    /**
     * Constants list order
     */
    CONST LIST_ORDER_1 = 'list_order_1';
    CONST LIST_ORDER_2 = 'list_order_2';
    CONST LIST_ORDER_3 = 'list_order_3';

    /**
     * Constant Choices
     *
     */

    CONST CHOICE_HOME_PAGE = 'homepage';
    CONST CHOICE_CATEGORY = 'category';
    CONST CHOICE_DETAIL = 'detail';
    CONST CHOICE_VIDEO = 'video';

    public static function getChoices()
    {
        return array(
            self::CHOICE_HOME_PAGE => t('frontend', 'Home'),
            self::CHOICE_CATEGORY => t('frontend', 'Category'),
            self::CHOICE_DETAIL => t('frontend', 'Detail'),
            self::CHOICE_VIDEO => t('frontend', 'Video'),
        );
    }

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
    public static function getDisplayOrderDetail()
    {
        return [
            Constant::DISPLAY_ORDER_LEVEL_1 => t('frontend', 'Priority 1'),
            Constant::DISPLAY_ORDER_LEVEL_2 => t('frontend', 'Priority 2'),
        ];
    }
}