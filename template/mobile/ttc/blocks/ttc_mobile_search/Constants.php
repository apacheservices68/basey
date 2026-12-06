<?php


namespace template\mobile\ttc\blocks\ttc_mobile_search;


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