<?php
/**
 * @author : Qhoi
 * @time ../11/2019
 * @package : template\desktop\ttcv2
 */
namespace template\desktop\ttcv2\blocks\ttc_common;

class Constants
{
    const TYPE_LIST_MOST_VIEW_24H = 'list_most_view_24h';

    const PAGE_404 = '_page_404';
    const DETAIL_NEWLIST = '_detail_newlist';
    const TOPIC_HASTAG = '_topic_hastag';
    const SEND_FILE='_send_file';
    const XU_HUONG='_xuhuong';
    const NOI_BAT='_noibat';
    const DE_XUAT='_dexuat';
    const DEFAULT_TOPLIST='_default_toplist';
    const SEARCH='_search';
    public static function getChose()
    {
        return [
            self::PAGE_404 => 'Chọn block 404 PC',
            self::DETAIL_NEWLIST=>'Detail Newlist',
            self::TOPIC_HASTAG=>'Topic hastag',
            self::SEND_FILE=>'Page Gui file',
            self::XU_HUONG=>'Page Xu Huong',
            self::NOI_BAT=>'Page Noi Bat',
            self::DE_XUAT=>'Page De Xuat',
            self::SEARCH=>'SEARCH'
        ];
    }
    public static function getKeyMostview(){
        $app = env('TTC_APP_ID');
        $pre = env('S3_KEY_PREFIX');
        $type = self::TYPE_LIST_MOST_VIEW_24H;
        $key = getKeyByType($app, $pre, $type);
        return $key;
    }
}