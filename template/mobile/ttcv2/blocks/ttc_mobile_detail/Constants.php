<?php

namespace template\mobile\ttcv2\blocks\ttc_mobile_detail;

use template\components\ttc\TtcHelpers;

class Constants
{
    const TYPE_NEWS_POST=1;
    const TYPE_ONE_PIC=2;
    const TYPE_MULTIPLE_PIC=3;
    const TYPE_COMIC_POST=4;

    const VIEW_CONTENT_DEFAULT = '_content_default';
    const DETAIL = '_detail';
    const DETAIL_VIDEO = '_detail_video';
    const TOP_RELATED_OBJ ='_top_related';
    const VIEWS_DEFAULT ='_default_view';
    const BIEM_HOA_MUTIPLE = '_bh_mutiple_pic';
    const COMIC_VIEWS='_comic';
    public static function getChose()
    {
        return [
            self::DETAIL => 'Detail',
            self::DETAIL_VIDEO => 'Detail Video',
            self::TOP_RELATED_OBJ=>'Tin Liên Quan Đầu Trang '
        ];
    }
}