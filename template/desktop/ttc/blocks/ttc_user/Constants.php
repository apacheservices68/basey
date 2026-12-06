<?php
/**
 * Created by QuocHoi.
 * Date: 19/03/2019
 * Time: 9:21
 */

namespace template\desktop\ttc\blocks\ttc_user;

class Constants
{
    //parma
    CONST TITLE = 'title';
    CONST CHOICE = 'choice';
    CONST NUMBER = 'number';
    //view
    CONST LEFT_PROFILE = 'left_profile';
    CONST DETAIL_PROFILE = 'detail_profile';
    CONST DETAIL_SEND = 'detail_send';

    public static function getChoices()
    {
        return array(
            self::LEFT_PROFILE=>t('frontend','Left Profile'),
            self::DETAIL_PROFILE=>t('frontend','Detail Profile'),
        );
    }

}
