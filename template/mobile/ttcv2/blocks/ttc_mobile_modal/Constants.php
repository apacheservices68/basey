<?php

namespace template\mobile\ttcv2\blocks\ttc_mobile_modal;

use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;

class Constants
{
    const TYPE_LIST_MOST_VIEW_24H = 'list_most_view_24h';

    const MODAL_LIST_RELATED = '_modal_list_related';
    const MODAL_LIST_NEWEST = '_modal_list_newest';
    const MODAL_LIST_PROPENSITY = '_modal_list_propensity';
    const MODAL_LIST_OFFER = '_modal_list_offer';
    const MODAL_LIST_MOST_VIEWS = '_modal_list_most_view';
    const MODAL_COMMENT = '_modal_comment';
    const DETAIL_PAGE= 'ttc/post';
    const DETAIL_VIDEO= 'ttc/video/post-video';
    public static function getChose()
    {
        return [
            self::MODAL_LIST_RELATED => 'Modal Tin Mới khác',
            self::MODAL_LIST_NEWEST => 'Modal Tin Mới Nhất',
            self::MODAL_LIST_PROPENSITY => 'Modal Tin Xu Hướng',
            self::MODAL_LIST_OFFER => 'Modal Tin Đề Xuất',
            self::MODAL_LIST_MOST_VIEWS => 'Modal Tin Xem Nhiều',
            self::MODAL_COMMENT=>'Modal Chi Tiết bình luận'
        ];
    }
    public static function getTerm(){
        $list_terms = TtcHelpers::getListTerms();
        $arr =[];
        if(!empty($list_terms)){
            foreach ($list_terms as $key => $val) {
                if ($val['parent'] == getenv('TTC_TERM_VIDEO')) {
                    unset($key);
                } else {
                    array_push($arr, $val);
                }
            }
            unset($arr[0]);
            unset($arr[8]);
            array_push($arr, ['id'=>-1,'name'=>' Nổi Bật']);
            $list = !empty($arr) ? modelToDropdown($arr, 'id', 'name') : array();
            return $list;
        }
    }
    public static function getSlugcat(){
        if (q()->get('tslug')) {
            $slug = TtcConstants::TTC_PRE_SLUG . '/' . q()->get('tslug') . '/' . q()->get('slug');
        } else {
            $slug = TtcConstants::TTC_PRE_SLUG . '/' . q()->get('slug');
        }
        $slug = str_replace(TtcConstants::TTC_BEGIN_SLUG, '', $slug);
        $slugCat = str_replace(TtcConstants::TTC_END_SLUG, '', $slug);
        return $slugCat;
    }
    public static function getTermbyOtherTerm($Termid)
    {
        switch ($Termid) {
            case getenv('TTC_TERM_GIAI_TRI') :
                return getenv('TTC_TERM_SUC_KHOE');
                break;
            case getenv('TTC_TERM_SUC_KHOE') :
                return getenv('TTC_TERM_ZIOI_TRE');
                break;
            case getenv('TTC_TERM_ZIOI_TRE') :
                return getenv('TTC_TERM_TRUYEN_TRANH');
                break;
            case getenv('TTC_TERM_TRUYEN_TRANH') :
                return getenv('TTC_TERM_BIEM_HOA');
                break;
            case getenv('TTC_TERM_BIEM_HOA') :
                return getenv('TTC_TERM_DOI_CUOI');
                break;
            case getenv('TTC_TERM_DOI_CUOI') :
                return getenv('TTC_TERM_TIN_TUC');
                break;
            case getenv('TTC_TERM_TIN_TUC') :
                return getenv('TTC_TERM_GIAI_TRI');
                break;
            default:
                return getenv('TTC_TERM_TIN_TUC');
                break;
        }
    }
    public static function getKeyMostview(){
        $app = env('TTC_APP_ID');
        $pre = env('S3_KEY_PREFIX');
        $type = self::TYPE_LIST_MOST_VIEW_24H;
        $key = getKeyByType($app, $pre, $type);
        return $key;
    }
}