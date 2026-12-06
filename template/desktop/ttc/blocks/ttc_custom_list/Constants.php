<?php
/**
 * @author quocdaijr
 * @time 15:25, 11/03/2019
 * @package template\desktop\ttc\blocks\ttc_custom_list
 * @version 1.0
 */

namespace template\desktop\ttc\blocks\ttc_custom_list;


class Constants
{

    CONST PRE_SLUG = 'ttc';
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

    CONST DISPLAY_VERTICAL = 'vertical';
    CONST DISPLAY_HORIZONTAL = 'horizontal';
    CONST DISPLAY_HORIZONTAL_2 = 'horizontal_2'; // Biem hoa index
    CONST DISPLAY_2_COLUMNS = '2_columns';
    CONST DISPLAY_SIDEBAR_TABLE = 'sidebar_table';
    CONST DISPLAY_SIDEBAR_TABLE_NEWEST = 'sidebar_table_newest';
    CONST DISPLAY_SIDEBAR_TABLE_MOSTVIEW = 'sidebar_table_mostview';
    CONST DISPLAY_SIDE_MAIN_HOME = 'side_main_home';

    CONST DISPLAY_VIDEO = 'video';
    CONST DISPLAY_BIEM_HOA = 'biem_hoa';
    CONST DISPLAY_ALL = 'all';
    /**
     * Constant News Type
     */
    CONST NEWS_NEWEST = 'news_newest';
    CONST NEWS_MOSTVIEW = 'news_mostview';
    CONST NEWS_HIGHLIGHT_VS_NEWEST = 'news_highlight_vs_newest';

    /**
     *
     */
    CONST LIST_LEFT_CHOICE_TERM = 'list_left';
    CONST LIST_RIGHT_CHOICE_TERM = 'list_right';

    CONST LIST_LEFT_CHOICE_TAG = 'list_left_tag';
    CONST LIST_RIGHT_CHOICE_TAG = 'list_right_tag';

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

    public static function getDisplayType()
    {
        $results = [];
        $choices = array_keys(static::getChoices());
        foreach ($choices as $choice) {
            switch ($choice) {
                case self::CHOICE_TERM:
                    $results[$choice] = [
                        self::DISPLAY_VERTICAL => t('frontend', 'Display Vertical'),
                        self::DISPLAY_HORIZONTAL => t('frontend', 'Display Horizontal'),
                        self::DISPLAY_HORIZONTAL_2 => t('frontend', 'Display Horizontal Biem Hoa'),
                        self::DISPLAY_2_COLUMNS => t('frontend', 'Display 2 Columns'),
                        self::DISPLAY_SIDEBAR_TABLE => t('frontend', 'Display Sidebar Table'),
                        self::DISPLAY_SIDE_MAIN_HOME => t('frontend', 'Display Side Main Home'),
                    ];
                    break;
                case self::CHOICE_NEWEST:
                    $results[$choice] = [
                        self::DISPLAY_HOME => t('frontend', 'Home'),
                        self::DISPLAY_CATEGORY => t('frontend', 'Category'),
                        self::DISPLAY_CATEGORY_2 => t('frontend', 'Category Biem Hoa'),
                        self::DISPLAY_DETAIL => t('frontend', 'Detail'),
                        self::DISPLAY_SIDEBAR_TABLE_NEWEST => t('frontend', 'Display Sidebar Table'),
                    ];
                    break;
                case self::CHOICE_MOSTVIEW:
                    $results[$choice] = [
                        self::DISPLAY_SIDEBAR_TABLE_MOSTVIEW => t('frontend', 'Display Sidebar Table'),
                        self::DISPLAY_VIDEO => t('frontend', 'Display Video'),
                        self::DISPLAY_BIEM_HOA => t('frontend', 'Display Biem Hoa'),
                        self::DISPLAY_ALL => t('frontend', 'Display All'),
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

    public static function getNewsType(){
        return array(
            self::NEWS_NEWEST => t('frontend', 'Newest'),
            self::NEWS_MOSTVIEW => t('frontend', 'Mostview'),
        );
    }
    public static function getNewsTypeFull(){
        return [
            self::NEWS_NEWEST => t('frontend', 'Newest'),
            self::NEWS_MOSTVIEW => t('frontend', 'Mostview'),
            self::NEWS_HIGHLIGHT_VS_NEWEST => t('frontend', 'Highlight and Newest')
        ];
    }
}