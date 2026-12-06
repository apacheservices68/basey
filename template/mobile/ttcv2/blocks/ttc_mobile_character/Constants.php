<?php
/**
 * @author : Quochoi
 * @time ../11/2019
 * @package : template\mobile\ttcv2
 */
namespace template\mobile\ttcv2\blocks\ttc_mobile_character;

class Constants
{
    const CHARACTER_DETAIL = '_character_detail';
    const LIST_POST_OF_CHAR = '_list_post_of_char';
    public static function getChose()
    {
        return [
            self::CHARACTER_DETAIL => 'Character Detail',
            self::LIST_POST_OF_CHAR=>'List Post OF Character'
        ];
    }
}