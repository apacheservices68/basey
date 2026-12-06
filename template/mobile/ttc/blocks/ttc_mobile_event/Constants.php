<?php
/**
 * Created by PhpStorm.
 * User: loinv
 * Date: 13/07/19
 * Time: 14:00
 */

namespace template\mobile\ttc\blocks\ttc_mobile_event;


class Constants
{
    const LIST_OBJECT_BY_EVENT = 'list_object_by_event';
    const EVENT_DETAIL = 'event_detail';
    const RELATED_EVENT = 'related_event';
    const LIST_SLIDER_BY_POSITION_THREAD = 'list_slider_by_position_thread';

    public static function getChoice()
    {
        return array(
            self::LIST_OBJECT_BY_EVENT => 'List bài viết theo sự kiện',
            self::EVENT_DETAIL => 'Thông tin sự kiện',
            self::RELATED_EVENT => 'Sự kiện khác',
            self::LIST_SLIDER_BY_POSITION_THREAD => 'List slider bài viết theo sự kiện',
        );
    }
}