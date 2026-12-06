<?php
/**
 * @author quocdaijr
 * @time 05/07/2019
 * @package template\desktop\ttc\blocks\ttc_event
 * @version 1.0
 */

namespace template\desktop\ttc\blocks\ttc_event;


class Constants
{
    const LIST_OBJECT_BY_EVENT = 'list_object_by_event';
    const EVENT_DETAIL = 'event_detail';
    const RELATED_EVENT = 'related_event';

    public static function getChoice()
    {
        return array(
            self::LIST_OBJECT_BY_EVENT => 'List bài viết theo sự kiện',
            self::EVENT_DETAIL => 'Thông tin sự kiện',
            self::RELATED_EVENT => 'Sự kiện khác',
        );
    }
}