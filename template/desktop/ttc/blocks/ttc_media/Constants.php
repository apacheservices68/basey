<?php
/**
 * @author quocdaijr
 * @time 16:11, 15/03/2019
 * @package template\desktop\ttc\blocks\ttc_media
 * @version 1.0
 */

namespace template\desktop\ttc\blocks\ttc_media;

class Constants
{
    /**
     * Constant Choices
     */
    CONST CHOICE_HOME = 'homepage';
    CONST CHOICE_VIDEO = 'video';

    /**
     * Constant News Type
     */
    CONST VIDEO_DETAIL = 'detail';
    CONST NEWS_NEWEST = 'newest';
    CONST NEWS_MOSTVIEW = 'mostview';
    CONST NEWS_ALL_CATEGORY = 'all_category';
    CONST NEWS_FEATURED = 'featured';
    CONST NEWS_FEATURED_DETAIL = 'featured_detail';
    CONST NEWS_FEATURED_HOME = 'featured_home';

    CONST LIST_PRIMARY = 'list_primary';
    CONST LIST_NEWEST = 'list_newest';


    public static function getChoices(){
        return [
            self::CHOICE_HOME =>  t('frontend', 'Homepage'),
            self::CHOICE_VIDEO =>  t('frontend', 'Video'),
        ];
    }

    public static function getNewsType()
    {
        $results = [];
        $choices = array_keys(static::getChoices());
        foreach ($choices as $choice) {
            switch ($choice) {
                case self::CHOICE_HOME:
                    $results[$choice] = [
                        self::NEWS_FEATURED_HOME => t('frontend', 'Featured Home'),
                    ];
                    break;
                case self::CHOICE_VIDEO:
                    $results[$choice] = [
                        self::NEWS_NEWEST => t('frontend', 'Newest'),
                        self::NEWS_MOSTVIEW => t('frontend', 'Mostview'),
                        self::NEWS_ALL_CATEGORY => t('frontend', 'All Category'),
                        self::NEWS_FEATURED => t('frontend', 'Featured'),
                        self::NEWS_FEATURED_DETAIL => t('frontend', 'Featured Detail'),
                        self::VIDEO_DETAIL=>t('frontend','Video Detail')
                    ];
                    break;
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