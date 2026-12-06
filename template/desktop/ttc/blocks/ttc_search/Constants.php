<?php
/**
 * @author quocdaijr
 * @time 16:18, 20/03/2019
 * @package template\desktop\ttc\blocks\ttc_search
 * @version 1.0
 */

namespace template\desktop\ttc\blocks\ttc_search;


class Constants
{
    CONST NUMBER_ITEMS = 10;

    CONST SEARCH_HEADER = 'search_header';
    CONST SEARCH_RESULT = 'search_result';

    public static function getChoices(){
        return [
            self::SEARCH_HEADER => t('frontend', 'Search Header'),
            self::SEARCH_RESULT => t('frontend', 'Search Result'),
        ];
    }
}