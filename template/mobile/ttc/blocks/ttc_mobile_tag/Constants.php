<?php
/**
 * Created by QuocHoi.
 * Date: 19/03/2019
 * Time: 9:21
 */

namespace template\mobile\ttc\blocks\ttc_mobile_tag;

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
    CONST DIFF_TAG = 'different_tag';
    CONST LEFT_TAG_DETAIL ='left_detail';
    CONST TAG_POST ='_list_post_by_tag';
    CONST LIST_TAG ='list_tag';

    public static function getChoices()
    {
        return array(
            self::LEFT_TAG_DETAIL=>t('frontend','Tag Detail'),
            self::DIFF_TAG=>t('frontend','Sự Kiện Khác'),
            self::LIST_TAG=>t('frontend','List Tag'),
        );
    }
}
