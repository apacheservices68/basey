<?php
namespace lib\components\notification;


/**
 * Class Constant
 * Created by PhpStorm
 * Author: Vinh Banh <apacheservices68@gmail.com>
 * @package lib\components\notification
 */
class Constant
{
    const ZYZ_SESS_CMS_SIGNIN_NAME  = 'zyz_signin';
    const ZYZ_2FA                   = '@ZYZ';
    const ZYZ_CAPTCHA_NAME          = 'verifyCode';
    const ZYZ_ENABLE_OTP_EMAIL      = 1;
    const ZYZ_ENABLE_OTP_MSG        = 1;
    const ZYZ_ENABLE_OTP_CALLING    = 0;
    const ZYZ_SECURITY_ACTION       = 'site/security';
    const ZYZ_ENABLE_SERVICE        = 1;

    public static function getAllowServices(){
        return [
            'email' => self::ZYZ_ENABLE_OTP_EMAIL,
            'sms'   => self::ZYZ_ENABLE_OTP_MSG,
            'call'  => self::ZYZ_ENABLE_OTP_CALLING
        ];
    }

    public static function getMsgServices(){
        return [
            'sms'   => t('backend','Receive auth code thought sms'),
            'email' => t('backend','Receive auth code thought email'),
            'call'  => t('backend','Receive auth code thought calling')
        ];
    }


}