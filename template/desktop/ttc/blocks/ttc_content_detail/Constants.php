<?php
/**
 * @author quocdaijr
 * @time 09:25, 20/03/2019
 * @package template\desktop\ttc\blocks\ttc_content_detail
 * @version 1.0
 */

namespace template\desktop\ttc\blocks\ttc_content_detail;


class Constants
{
    CONST DETAIL_HEADER = 'detail_header';
    CONST DETAIL_CONTENT = 'detail_content';
    CONST DETAIL_LIST_MORE = 'detail_list_more';

    public static function getChoice(){
        return [
            self::DETAIL_HEADER => t('frontend', 'Detail Header'),
            self::DETAIL_CONTENT => t('frontend', 'Detail Content'),
            self::DETAIL_LIST_MORE => t('frontend', 'Detail List More'),
        ];
    }
}