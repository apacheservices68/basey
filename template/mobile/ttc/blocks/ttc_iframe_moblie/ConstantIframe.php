<?php
/**
 * Created by PhpStorm.
 * User: thanhdanpc
 * Date: 23/09/2018
 * Time: 19:55
 */
namespace template\mobile\ttc\blocks\ttc_iframe_moblie;


class ConstantIframe
{
    /*
     * constant display
     * */
    const DISPLAY_TABLET = '_tablet';
    const DISPLAY_MOBILE = '_mobile';

    public static function getChose()
    {
        return [
            self::DISPLAY_TABLET => 'Chọn Iframe Tablet',
            self::DISPLAY_MOBILE => 'Chọn Iframe mobile',
        ];
    }
}