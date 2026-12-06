<?php
/**
 * @author quocdaijr
 * @time 11:09, 21/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */

namespace template\desktop\ttc\blocks\ttc_character;

class Constants
{
    CONST CHOICE_PROFILE = 'profile';
    CONST CHOICE_BANNER = 'banner';
    CONST CHOICE_LIST_CHAR = 'list_char';
    CONST CHOICE_LIST_MOST_CHAR = 'list_most_char';
    CONST CHOICE_LIST_CHAR_RELATED = 'list_char_related';
    CONST CHOICE_NEWS_CHAR = 'news_char';

//    CONST NEWS_NEWEST = 'newest';
    CONST NEWS_HIGHLIGHT_VS_NEWEST = 'highlight_vs_newest';
//    CONST NEWS_MOSTVIEW = 'mostview';

    CONST NEWS_BY_VIEW = 'by_view';
    CONST NEWS_BY_LIKE = 'by_like';
    CONST NEWS_BY_FOLLOW = 'by_follow';

    CONST PRIMARY_LIST = 'primary_list';
    CONST NEWEST_LIST = 'newest_list';

    public static function getChoice(){
        return [
            self::CHOICE_PROFILE => t('frontend', 'Profile'),
            self::CHOICE_BANNER => t('frontend', 'Banner'),
            self::CHOICE_LIST_CHAR => t('frontend', 'List Character'),
            self::CHOICE_LIST_CHAR_RELATED => t('frontend', 'List Character Related'),
            self::CHOICE_LIST_MOST_CHAR => t('frontend', 'List Most Character '),
            self::CHOICE_NEWS_CHAR => t('frontend', 'List News By Character'),
        ];
    }

    public static function getNewsType(){
        $results = [];
        $choices = array_keys(static::getChoice());
        foreach ($choices as $choice) {
            switch ($choice) {
                case self::CHOICE_NEWS_CHAR:
                    $results[$choice] = [
//                        self::NEWS_NEWEST => t('frontend', 'Newest'),
                        self::NEWS_HIGHLIGHT_VS_NEWEST => t('frontend', 'Highlight and Newest')
                    ];
                    break;
                case self::CHOICE_LIST_CHAR:
                case self::CHOICE_LIST_CHAR_RELATED:
                case self::CHOICE_LIST_MOST_CHAR:
                    $results[$choice] = [
                        self::NEWS_BY_LIKE => t('frontend', 'By Like'),
                        self::NEWS_BY_FOLLOW => t('frontend', 'By Follow'),
//                        self::NEWS_BY_VIEW => t('frontend', 'By View'),
                    ];
                    break;
                default:
                    break;
            }
        }
        return $results;
    }

}