<?php
/**
 * Created by PhpStorm.
 * User: loinguyen
 * Date: 26/03/19
 * Time: 14:13
 */

namespace template\mobile\ttc\blocks\ttc_mobile_media;


class Constants
{
    /**
     * Constant List all
     *
     */
    CONST ID_ALL = 1;
    /**
     * Constant Choices
     *
     */
    CONST CHOICE_TERM = 'term';
    CONST CHOICE_ALL_CATEGORY = 'all_category';
    CONST CHOICE_DETAIL_MEDIA = 'detail_media';
    /**
     * Constant Display
     */
    CONST DISPLAY_ALL_CATEGORY = 'all_category';
    CONST DISPLAY_DETAIL_MEDIA = 'detail_media';

    /**
     * Constant News Type
     */
    CONST NEWS_MOST_VIEW = 'news_most_view';
    CONST NEWS_HIGHLIGHT_VS_NEWEST = 'news_highlight_vs_newest';
    CONST NEWS_TERM_VIDEO = 'news_term_video';

    /**
     *
     */
    CONST LIST_PRIOR = 'list_prior';
    CONST LIST_NEWEST = 'list_newest';
    CONST LIST_PRIMARY = 'list_primary';

    public static function getChoices()
    {
        return array(
            self::CHOICE_TERM => t('frontend', 'Term'),
            self::CHOICE_ALL_CATEGORY => t('frontend', 'All category'),
            self::CHOICE_DETAIL_MEDIA => t('frontend', 'Detail media'),
        );
    }

    public static function getNewsTypeFull(){
        return [
            self::NEWS_MOST_VIEW => t('frontend', 'Most view'),
            self::NEWS_HIGHLIGHT_VS_NEWEST => t('frontend', 'Highlight and Newest'),
            self::NEWS_TERM_VIDEO => t('frontend', 'Term Video')
        ];
    }

}