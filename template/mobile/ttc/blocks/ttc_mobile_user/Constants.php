<?php
/**
 * Created by QuocHoi.
 * Date: 19/03/2019
 * Time: 9:21
 */

namespace template\mobile\ttc\blocks\ttc_mobile_user;

class Constants
{
    //parma
    CONST TITLE = 'title';
    CONST CHOICE = 'choice';
    CONST NUMBER = 'number';
    //view
    CONST USERBLOCK = 'blockuser';
    CONST DETAIL_SEND='detail_send';

    public static function getChoices()
    {
        return array(
            self::USERBLOCK=>t('frontend','User mobile'),
        );
    }

}
