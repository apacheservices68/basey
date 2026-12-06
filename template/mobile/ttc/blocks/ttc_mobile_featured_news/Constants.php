<?php
/**
 * @author quocdaijr
 * @time 15:58, 25/03/2019
 * @package ${NAMESPACE}
 * @version 1.0
 */
namespace template\mobile\ttc\blocks\ttc_mobile_featured_news;

class Constants
{
    CONST CHOICE_HOME_PAGE = 'homepage';
    CONST CHOICE_CATEGORY = 'category';
    CONST CHOICE_CATEGORY_2 = 'category_2';
    CONST CHOICE_FEATURE_BIEMHOA= 'feature_bh';
    CONST LIST_PRIOR = 'prior';
    CONST LIST_NEWEST = 'newest';

    public static function getChoices()
    {
        return array(
            self::CHOICE_HOME_PAGE => t('frontend', 'Home'),
            self::CHOICE_CATEGORY => t('frontend', 'Category'),
            self::CHOICE_CATEGORY_2 => t('frontend', 'Category Biem Hoa'),
        );
    }
    public static function getChoseHomePage()
    {
        return array(
            self::CHOICE_FEATURE_BIEMHOA => t('frontend', 'Feature và Biếm Họa'),
        );
    }
}