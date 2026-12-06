<?php
namespace backend\modules\content\config;

use common\models\User;
use yii\helpers\Html;

class Constant
{
    /**
     * Constant related to Page
     *
     */
    const OBJECT_ACTIVE = 1;
    const OBJECT_DISABLE = 0;

    public static function getPageStatus()
    {
        return [
            self::OBJECT_ACTIVE  => t("backend", "Active"),
            self::OBJECT_DISABLE => t("backend", "Disable"),
        ];
    }
    //time autosave
    const TIME_AUTOSAVE = 30;
    /**
     * Constant object base
     * */
    /**
     * Constant related to Object
     *
     */
    const OBJECT_STATUS_PUBLISHED = 1;
    const OBJECT_STATUS_DRAFT = 2;
    const OBJECT_STATUS_PENDING = 3;
    const OBJECT_STATUS_HIDDEN = 4; // Return article
    const OBJECT_STATUS_MYCONTENT = 5;
    const OBJECT_STATUS_TRANSFERTOME = 6;
    const OBJECT_STATUS_RELATED_TO_ME = 7;
    const OBJECT_STATUS_DELETED = 8;
    const OBJECT_STATUS_STORE = 9; // Include hiddden and deleted
    const OBJECT_STATUS_PROCESSING = 10;
    const OBJECT_STATUS_PUBLISHED_PAGE = 11;
    const OBJECT_STATUS_SEARCH = 12;
    const OBJECT_STATUS_EDITOR_PENDING = 13; // Status is pending of btv and Tkts can view it
    const OBJECT_STATUS_PAUSE = 14; // Pause article (only for tkts)

    // hub code
    const OBJECT_STATUS_NEWS = 15;
    const OBJECT_STATUS_APPROVED_ARTICLE = 16; // Texto object is approved by btv and chage to article
    const OBJECT_STATUS_APPROVED_NEWS = 17; // Texto object is approved by btv and chage to news
    const OBJECT_STATUS_APPROVED_ALL = 18; // Texto object is approved by btv and chage to article and news
    const OBJECT_STATUS_NEWSPAPER_ON_PAGE = 19; // News object is edited by Vitinh-Kythuattrinhbay and ready to publish

    // atex
    const OBJECT_STATUS_NEWSPAPER_DRAFT = 20; // Story
    const OBJECT_STATUS_NEWSPAPER_BT1 = 21;
    const OBJECT_STATUS_NEWSPAPER_TSHT = 22;
    const OBJECT_STATUS_NEWSPAPER_ONPAGE = 23; // Story
    const OBJECT_STATUS_NEWSPAPER_MORASSE = 24;
    const OBJECT_STATUS_NEWSPAPER_MORASSE1 = 25;
    const OBJECT_STATUS_NEWSPAPER_MORASSE2 = 26;
    const OBJECT_STATUS_NEWSPAPER_TTV = 27;
    const OBJECT_STATUS_NEWSPAPER_PUBLISH = 28; // Story is published

    // TTTT
    const OBJECT_STATUS_TTTT = 30; // Only in TTTT

    const OBJECT_STATUS_PENDING_ROLE= 50;

    const OBJECT_ALLOW_COMMENT = 1;
    const OBJECT_DISABLE_COMMENT = 2;

    const DISPLAY_ORDER_NORMAL = 0;
    const DISPLAY_ORDER_LEVEL_1 = 1;
    const DISPLAY_ORDER_LEVEL_2 = 2;
    const DISPLAY_ORDER_LEVEL_3 = 3;

    /**
     * Constant related to Transfer
     *
     */
    const TRANS_ROLE = 1;
    const TRANS_PERSON = 2;
    const TRANS_STATUS = 3;

    const TERM_STATUS_INACTIVE = 0;
    const TERM_STATUS_ACTIVE = 1;

//    public static function getTermStatus()
//    {
//        return [
//            self::TERM_STATUS_INACTIVE => 'Inactive',
//            self::TERM_STATUS_ACTIVE   => 'Active',
//        ];
//    }


    public static function getTermStatus($id = null)
    {
        $results = [
            self::TERM_STATUS_ACTIVE   => t('backend','Active'),
            self::TERM_STATUS_INACTIVE => t('backend','Disable'),
        ];
        return $id === null  ? $results : $results[$id];
    }

    /**
     * Constant character
     *
     */
    const SLUG_BUILD_CHAR = 'ttc/biem-hoa';
    const CHAR_FOLLOW = 'f';
    const CHAR_LIKE = 'l';
    const CHAR_VIEW = 'v';
    const CHAR_STATUS_INACTIVE = 0;
    const CHAR_STATUS_ACTIVE = 1;

    public static function getCharStatus()
    {
        return [
            self::CHAR_STATUS_INACTIVE => 'Inactive',
            self::CHAR_STATUS_ACTIVE   => 'Active',
        ];
    }

    /**
     * Constant term order
     */

    const SELECTOR = '.select2-selection__choice';
    const TERM_ORDER_PERM_CHECK = 0;
    const TERM_ORDER_NORMAL = 0;
    const TERM_ORDER_PRIMARY = 1;
    const TERM_ORDER_PRIMARY_2 = 2;
    const TERM_ORDER_PRIMARY_3 = 3;
    const TERM_ORDER_PRIMARY_4 = 4;

    public static function getTermOrder()
    {
        return isC() ? [
            self::TERM_ORDER_NORMAL    => t('backend', 'Normal'),
            self::TERM_ORDER_PRIMARY   => t('backend', "Priority 1"),
            self::TERM_ORDER_PRIMARY_2 => t('backend', "Priority 2"),
            self::TERM_ORDER_PRIMARY_3 => t('backend', "Priority 3"),
            self::TERM_ORDER_PRIMARY_4 => t('backend', "Priority 4"),
        ] : [
            self::TERM_ORDER_NORMAL    => t('backend', 'Normal'),
            self::TERM_ORDER_PRIMARY   => t('backend', "Priority 1"),
            self::TERM_ORDER_PRIMARY_2 => t('backend', "Priority 2"),
            self::TERM_ORDER_PRIMARY_3 => t('backend', "Priority 3"),
        ]
            ;
    }

    public static function getTermOrderV2()
    {
        return isC() ? [
            self::TERM_ORDER_NORMAL    => t('backend', 'Normal'),
            self::TERM_ORDER_PRIMARY   => t('backend', "Priority 1"),
            self::TERM_ORDER_PRIMARY_2 => t('backend', "Priority 2"),
            self::TERM_ORDER_PRIMARY_3 => t('backend', "Priority 3"),
        ] : [
            self::TERM_ORDER_NORMAL    => t('backend', 'Normal'),
            self::TERM_ORDER_PRIMARY   => t('backend', "Priority 1"),
            self::TERM_ORDER_PRIMARY_2 => t('backend', "Priority 2"),
            self::TERM_ORDER_PRIMARY_3 => t('backend', "Priority 3"),
        ]
            ;
    }

    const LAYOUT_DEFAULT = 0;
    const LAYOUT_ONE_COL = 1;
    const LAYOUT_TWO_COL = 2;
    const LAYOUT_ORDER = 3;

    const TTN_LAYOUT_DEFAULT = 0;
    const TTN_LAYOUT_ONE_COL = 1;
    const TTN_LAYOUT_TWO_COL = 2;
    const TTN_LAYOUT_VID = 3;
    const TTN_LAYOUT_AUD = 4;
    const TTN_LAYOUT_GAL = 5;
    const TTN_LAYOUT_MAG = 6;

    public static function getLayoutList($type = 0)
    {
        return $type == 0 ? [
            self::LAYOUT_DEFAULT => t('backend', 'Layout default'),
            self::LAYOUT_ONE_COL => t('backend', 'Layout one'),
            self::LAYOUT_TWO_COL => t('backend', 'Layout two'),
            self::LAYOUT_ORDER   => t('backend', 'Layout other'),
        ] :
            [
                self::TTN_LAYOUT_DEFAULT => t('backend', 'Layout default'),
                self::TTN_LAYOUT_ONE_COL => t('backend', 'Layout one'),
                self::TTN_LAYOUT_TWO_COL => t('backend', 'Layout two'),
                self::TTN_LAYOUT_VID   => t('backend', 'Layout video'),
                self::TTN_LAYOUT_AUD   => t('backend', 'Layout audio'),
                self::TTN_LAYOUT_GAL   => t('backend', 'Layout gallery'),
            ];
    }

    public static function getLayoutMagazine()
    {
        return [self::TTN_LAYOUT_MAG   => t('backend', 'Layout magazine')];
    }



    public static function buildTermOrdered()
    {
        $result = '';
        $sep = '"sep1": "---------",';
        $end = '"quit": {name: "'.t('backend', 'quit').'", icon: function($element, key, item){ return \'context-menu-icon context-menu-icon-quit\'; }}';
        foreach (self::getTermOrder() as $key => $val) {
            $result .= '"' . $key . '":{' . ' name:"' . $val . '", icon: "' . $val . '"},' . "\n";
        }
        return isC() ? ($result) : ($result . $sep . $end);
    }

    public static function buildTermOrderedV2()
    {
        $result = '';
        $sep = '"sep1": "---------",';
        $end = '"quit": {name: "'.t('backend', 'quit').'", icon: function($element, key, item){ return \'context-menu-icon context-menu-icon-quit\'; }}';
        foreach (self::getTermOrderV2() as $key => $val) {
            $result .= '"' . $key . '":{' . ' name:"' . $val . '", icon: "' . $val . '"},' . "\n";
        }
        return isC() ? ($result) : ($result . $sep . $end);
    }

    /**
     * @param null $object
     * @return string
     * @throws \Exception
     */
    public static function buildWorkflowMenu($object = NULL)
    {
        $revoke = ['' => 'Select'];
        $htmlArray = [
            'review'   => Html::button(t('backend', 'Review'), ['class' => 'btn btn-primary', 'id' => 'btnReview']),
            'record'   => Html::button(t('backend', 'Record'), ['class' => 'btn btn-primary', 'id' => 'btnReview']),
            'reback1'  => Html::dropDownList('person_revoke', '', $revoke, ['class' => 'form-control person_related', 'empty' => t('backend', 'Select')]),
            'reback2'  => Html::button(t('backend', 'Back'), ['class' => 'btn btn-danger', 'id' => 'btnReback']),
            'sendto1'  => Html::textInput('person', '', ['class' => 'form-control', 'id' => 'form_send_to', 'placeholder' => t('backend', 'Send to'), 'empty' => t('backend', 'Send to')]),
            'sendto2'  => Html::button(t('backend', 'Send'), ['class' => 'btn btn-warning', 'id' => 'btnSendTo']),
            'process1' => Html::dropDownList('object_status', '', !is_null($object) ? $object : $revoke, ['class' => 'form-control', 'empty' => t('backend', 'Select')]),
            'process2' => Html::button(t('backend', 'Process object'), ['class' => 'btn btn-success', 'id' => 'send']),
        ];

        $res = '';
        foreach ($htmlArray as $key => $val) {
            $res .= $prefix . $val . $suffix;
        }
        return $res;
    }

    const OBJECT_MAX_TITLE = 11;
    const OBJECT_MAX_EXCERPT = 40;

    const OBJECT_KEY_ALLOW_STATUS = 'allowedObjectStatus';
    const OBJECT_KEY_TRANS_STATUS = 'allowedTransferTo';
    const OBJECT_KEY_CREATE_CONTENT_STATUS = 'allowedToCreateContent';
    const OBJECT_KEY_UPDATE_CONTENT_STATUS = 'allowedToUpdateContent';

    public static function getListKeyPermission()
    {
        return [
            self::OBJECT_KEY_ALLOW_STATUS,
            self::OBJECT_KEY_TRANS_STATUS,
            self::OBJECT_KEY_CREATE_CONTENT_STATUS,
            self::OBJECT_KEY_UPDATE_CONTENT_STATUS,
        ];
    }

    /**
     * @return array
     */
    public static function getObjectStatus()
    {
        return [
            self::OBJECT_STATUS_PUBLISHED         => t("backend", "Published"),
            self::OBJECT_STATUS_DRAFT             => t("backend", "Draft"),
            self::OBJECT_STATUS_PENDING           => t("backend", "Pending"),
            self::OBJECT_STATUS_PENDING_ROLE      => t("backend", "Pending"),
            self::OBJECT_STATUS_HIDDEN            => t("backend", "Return"),
            self::OBJECT_STATUS_DELETED           => t("backend", 'Delete'),
            self::OBJECT_STATUS_PAUSE             => t("backend", 'Pause'),
            self::OBJECT_STATUS_MYCONTENT         => t("backend", "My Content"),
            self::OBJECT_STATUS_TRANSFERTOME      => t("backend", "Transfer To Me"),
            self::OBJECT_STATUS_RELATED_TO_ME     => t("backend", 'Related to Me'),
            self::OBJECT_STATUS_NEWS              => t("backend", 'News'),
            self::OBJECT_STATUS_APPROVED_ARTICLE  => t("backend", 'Online'),
            self::OBJECT_STATUS_APPROVED_NEWS     => t("backend", 'Newspaper'),
            self::OBJECT_STATUS_APPROVED_ALL      => t("backend", 'Online + Newspaper'),
            self::OBJECT_STATUS_NEWSPAPER_ON_PAGE => t("backend", 'Hoàn tất mặt trang'),

            self::OBJECT_STATUS_NEWSPAPER_DRAFT    => t("backend", 'Bản thảo'),
            self::OBJECT_STATUS_NEWSPAPER_BT1      => t("backend", 'Biên tập 1'),
            self::OBJECT_STATUS_NEWSPAPER_TSHT     => t("backend", 'Tòa soạn hội tụ'),
            self::OBJECT_STATUS_NEWSPAPER_ONPAGE   => t("backend", 'Dựng trang'),
            self::OBJECT_STATUS_NEWSPAPER_MORASSE  => t("backend", 'Chuyển Morasse'),
            self::OBJECT_STATUS_NEWSPAPER_MORASSE1 => t("backend", 'Morasse đọc 1'),
            self::OBJECT_STATUS_NEWSPAPER_MORASSE2 => t("backend", 'Morasse đọc 2'),
            self::OBJECT_STATUS_NEWSPAPER_TTV      => t("backend", 'Tỉnh táo viên'),
            self::OBJECT_STATUS_NEWSPAPER_PUBLISH  => t("backend", 'Xuất in'),
        ];
    }

    public static function getNewsImportStatus($checkPermission = false)
    {
        if ($checkPermission) {
            return [
                self::OBJECT_STATUS_NEWSPAPER_PUBLISH => 'Xuất in',
                self::OBJECT_STATUS_NEWSPAPER_TTV => 'Tỉnh táo viên',
                self::OBJECT_STATUS_NEWSPAPER_DRAFT => 'Bản thảo',
                self::OBJECT_STATUS_NEWSPAPER_BT1 => 'Biên tập 1',
                self::OBJECT_STATUS_NEWSPAPER_TSHT => 'Tòa soạn hội tụ',
                self::OBJECT_STATUS_NEWSPAPER_ONPAGE => 'Dựng trang',
                self::OBJECT_STATUS_NEWSPAPER_MORASSE => 'Chuyển Morasse',
                self::OBJECT_STATUS_NEWSPAPER_MORASSE1 => 'Morasse đọc 1',
                self::OBJECT_STATUS_NEWSPAPER_MORASSE2 => 'Morasse đọc 2',
            ];
        } else {
            return [
                ['id' => self::OBJECT_STATUS_NEWSPAPER_PUBLISH, 'text' => 'Xuất in'],
                ['id' => self::OBJECT_STATUS_NEWSPAPER_TTV, 'text' => 'Tỉnh táo viên'],
                ['id' => self::OBJECT_STATUS_NEWSPAPER_DRAFT, 'text' => 'Bản thảo'],
                ['id' => self::OBJECT_STATUS_NEWSPAPER_BT1, 'text' => 'Biên tập 1'],
                ['id' => self::OBJECT_STATUS_NEWSPAPER_TSHT, 'text' => 'Tòa soạn hội tụ'],
                ['id' => self::OBJECT_STATUS_NEWSPAPER_ONPAGE, 'text' => 'Dựng trang'],
                ['id' => self::OBJECT_STATUS_NEWSPAPER_MORASSE, 'text' => 'Chuyển Morasse'],
                ['id' => self::OBJECT_STATUS_NEWSPAPER_MORASSE1, 'text' => 'Morasse đọc 1'],
                ['id' => self::OBJECT_STATUS_NEWSPAPER_MORASSE2, 'text' => 'Morasse đọc 2'],
            ];
        }
    }

    public static function getDisplayOrder()
    {
        return [
            self::DISPLAY_ORDER_NORMAL => t('backend', 'Normal'),
            self::DISPLAY_ORDER_LEVEL_1 => t('backend', 'Vedette 1'),
            self::DISPLAY_ORDER_LEVEL_2 => t('backend', 'Vedette 2'),
            self::DISPLAY_ORDER_LEVEL_3 => t('backend', 'Vedette 3'),
        ];
    }

    public static function getObjectCommentStatus()
    {
        return [
            self::OBJECT_ALLOW_COMMENT => t("backend", "Allow"),
            self::OBJECT_DISABLE_COMMENT => t("backend", "Disable"),
        ];
    }

    const OBJECT_ICON_NONE = 0;
    const OBJECT_ICON_AUDIO = 1;
    const OBJECT_ICON_VIDEO = 2;
    const OBJECT_ICON_GALLERY = 3;
    const OBJECT_ICON_COMMENT = 4;
    const OBJECT_ICON_LIVE = 5;
    const OBJECT_ICON_MAGAZINE = 6;

    const ICON_AUDIO_IMAGE_NAME = 'icon_audio.png';
    const ICON_VIDEO_IMAGE_NAME = 'icon_video.png';
    const ICON_GALLERY_IMAGE_NAME = 'icon_image.png';
    const ICON_COMMENT_IMAGE_NAME = 'cm.png';

    public static function objectIcons($lang='vi')
    {
        $icons = array();

        switch($lang){
            case 'vi':
                $icons = array(
                    //self::OBJECT_ICON_NONE=>t('site','None'),
                    self::OBJECT_ICON_AUDIO => t('site', 'Audio'),
                    self::OBJECT_ICON_VIDEO => t('site', 'Video'),
                    self::OBJECT_ICON_GALLERY => t('site', 'Gallery'),
                    self::OBJECT_ICON_LIVE => t('site', 'Live'),
                    self::OBJECT_ICON_MAGAZINE => t('site', 'Magazine'),
                );
                break;
            case 'en':
                $icons = array(
                    //self::OBJECT_ICON_NONE=>t('site','None'),
                    self::OBJECT_ICON_AUDIO => 'Audio',
                    self::OBJECT_ICON_VIDEO => 'Video',
                    self::OBJECT_ICON_GALLERY => 'Gallery',
                    self::OBJECT_ICON_LIVE => 'Live',
                    self::OBJECT_ICON_MAGAZINE => 'Magazine',
                );
                break;
            default:
                break;
        }

        return $icons;
    }

    /**
     * Define const for department
     */
    const ZONE_UNKNOWN = 1;
    const ZONE_TT = 2;
    const ZONE_TTO = 3;
    const ZONE_TTCT = 4;
    const ZONE_TTC = 5;
    const ZONE_AT = 6;
    const ZONE_TTN = 7;

    /**
     * Define id of tttt term
     */
    const TTTT_TERM_SLUG = 'tuong-thuat-truc-tuyen';

    public static function zoneTypes()
    {
        return [
            self::ZONE_TT => 'TT',
            self::ZONE_TTO => 'TTO',
            self::ZONE_TTCT => 'TTCT',
            self::ZONE_TTC => 'TTC',
            self::ZONE_AT => 'AT',
            self::ZONE_UNKNOWN => 'UNKNOWN',
            self::ZONE_TTN => 'TTN',
        ];
    }

    const MIN_DATE_LIST = 1200;

    /**
     * Get All role for transfer
     * @return array
     */
    public static function getTransferRoles()
    {
        return [
            User::ROLE_BBT,
            User::ROLE_TKTS,
            USER::ROLE_BTV,
            User::ROLE_PV,
            User::ROLE_MORASS,
            User::ROLE_TB
        ];
    }

    const OBJECT_LIVE_SK = 1;
}
