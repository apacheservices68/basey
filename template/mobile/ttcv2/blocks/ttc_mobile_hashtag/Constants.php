<?php
/**
 * @author : Quochoi
 * @time ../11/2019
 * @package : template\mobile\ttcv2
 */
namespace template\mobile\ttcv2\blocks\ttc_mobile_hashtag;

class Constants
{
    const PAGE_404 = '_page_404';
    const HASH_TAG = '_hashtag';
    public static function getChose()
    {
        return [
            self::PAGE_404 => 'Chọn block 404',
            self::HASH_TAG=>'Hashtag'
        ];
    }
}