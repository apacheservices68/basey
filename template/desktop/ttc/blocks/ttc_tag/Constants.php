<?php
/**
 * Created by QuocHoi.
 * Date: 19/03/2019
 * Time: 9:21
 */

namespace template\desktop\ttc\blocks\ttc_tag;

class Constants
{
    CONST APP_ID =15;
    //parma
    CONST TITLE = 'title';
    CONST CHOICE = 'choice';
    CONST NUMBER = 'number';
    CONST TAG_ID = 'tag_id';
    CONST LAYOUT ='Template';
    CONST SELECT_PAGE='select_page';
    const PAGE_PREFIX_TAG = 'chu-de';

    //view
    CONST EVENT_TAG = 'event_tag';
    CONST VIEWMOST_TAG = 'viewmost_tag';
    CONST BANNER_TAG ='banner_tag';
    CONST LEFT_TAG_DETAIL ='left_tag_detail';
    CONST DIF_TAG ='different_tag';
    CONST TAG_POST ='_list_post_by_tag';

    //Page
    CONST BIEM_HOA ='biem_hoa';
    CONST MOST_TAG='most_tag';
    CONST TRENDING='trending';

    public static function getChoices()
    {
        return array(
            self::BANNER_TAG=>t('frontend','Banner Page Trending'),
            self::LEFT_TAG_DETAIL=>t('frontend','Tag Left Tin Tức '),
            self::DIF_TAG=>t('frontend','Tag Khác '),
        );
    }
    public  static  function ChoseTagEvent()
    {
        return array(
            self::EVENT_TAG=>t('frontend','Cụm tin sự kiện/Chủ Đề '),
        );
    }
    public  static  function ChoseMostView()
    {
        return array(
            self::VIEWMOST_TAG=>t('frontend','Tag Xem Nhiều Nhất '),
        );
    }

    public  static  function ChosePage()
    {
        return array(
            self::BIEM_HOA=>t('frontend','Biếm Họa'),
            self::MOST_TAG=>t('frontend','Dòng Sự Kiện'),
            self::TRENDING=>t('frontend','Trending'),
        );
    }

}
