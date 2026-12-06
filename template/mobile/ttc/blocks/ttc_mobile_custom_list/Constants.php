<?php
/**
 * @author quocdaijr
 * @time 08:26, 25/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */
namespace template\mobile\ttc\blocks\ttc_mobile_custom_list;

class Constants
{
    /**
     * Constant List all
     *
     */
    const ID_ALL = 1;

    /**
     * Constant Choices
     *
     */
    const CHOICE_TERM = 'term';
    const CHOICE_MOSTVIEW = 'mostview';
    const CHOICE_NEWEST = 'newest';

    /**
     * Constant Display
     */
    CONST DISPLAY_HOME = 'home';
    CONST DISPLAY_CATEGORY = 'category';
    CONST DISPLAY_CATEGORY_2 = 'category_2'; // Biem Hoa Category
    CONST DISPLAY_DETAIL = 'detail';

    CONST DISPLAY_SLIDER = 'slider';
    CONST DISPLAY_BIEM_HOA = 'biem_hoa';
//    CONST DISPLAY_ALL = 'all';

    /**
     * Constant News Type
     */
    CONST NEWS_NEWEST = 'news_newest';
    CONST NEWS_MOSTVIEW = 'news_mostview';
    CONST NEWS_HIGHLIGHT_VS_NEWEST = 'news_highlight_vs_newest';

    /**
     *
     */
    CONST LIST_PRIOR = 'list_prior';
    CONST LIST_NEWEST = 'list_newest';

    public static function getChoices()
    {
        return array(
            self::CHOICE_TERM => t('frontend', 'Term'),
            self::CHOICE_NEWEST => t('frontend', 'Newest'),
            self::CHOICE_MOSTVIEW => t('frontend', 'Mostview 24h'),
        );
    }
    public static function getNewsTypeFull(){
        return [
//            self::NEWS_NEWEST => t('frontend', 'Newest'),
//            self::NEWS_MOSTVIEW => t('frontend', 'Mostview'),
            self::NEWS_HIGHLIGHT_VS_NEWEST => t('frontend', 'Highlight and Newest')
        ];
    }

    public static function getDisplayType()
    {
        $results = [];
        $choices = array_keys(static::getChoices());
        foreach ($choices as $choice) {
            switch ($choice) {
                case self::CHOICE_NEWEST:
                    $results[$choice] = [
                        self::DISPLAY_HOME => t('frontend', 'Home'),
                        self::DISPLAY_DETAIL => t('frontend', 'Detail'),
                        self::DISPLAY_CATEGORY => t('frontend', 'Category'),
                        self::DISPLAY_CATEGORY_2 => t('frontend', 'Category Biem Hoa'),
//                        self::DISPLAY_DETAIL => t('frontend', 'Detail'),
                    ];
                    break;
                case self::CHOICE_MOSTVIEW:
                    $results[$choice] = [
                        self::DISPLAY_SLIDER => t('frontend', 'Display Slider'),
                        self::DISPLAY_BIEM_HOA => t('frontend', 'Display Biem Hoa'),
//                        self::DISPLAY_ALL => t('frontend', 'Display All'),
                    ];
                    break;
                //-----------//
                default:
                    $results[$choice] = [
                        $choice => t('frontend', 'Default ' . ucfirst($choice))
                    ];
                    break;
            }
        }
        return $results;
    }

}