<?php
/**
 * Created by PhpStorm.
 * User: thanhdanpc
 * Date: 23/09/2018
 * Time: 19:55
 */
namespace template\desktop\ttc\blocks\ttc_iframe;

class ConstantIframe
{
    /*
     * constant display
     * */
    const IFRAME = '_iframe';
    const IFRAME_2 = '_iframe_2';
    const IFRAME_TABLET = '_iframe_tablet';
    public static function getChose()
    {
        return [
            self::IFRAME => 'iframe',
            self::IFRAME_2 => 'iframe 2',
            self::IFRAME_TABLET => 'iframe Tablet',
        ];
    }
}