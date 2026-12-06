<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\desktop\ttcv2
 */
namespace template\desktop\ttcv2\blocks\ttc_category;

use template\components\ttc\TtcHelpers;

class Constants
{
    const CATE_TOP_FEATURE = 'cate_top_feature';
    const _DEFAULT = 'list_default';
    const _BIEMHOA = 'list_biemhoa';
    const _COMIC = 'list_comic';
    const _LIST_CHARACTER = '_list_character';
    const _LEFT_AD= '_left_ad';
    public static function getChose()
    {
        return [
            self::CATE_TOP_FEATURE => 'Top Feature Danh Mục',
            self::_DEFAULT=>'List news Default',
            self::_BIEMHOA=>'List news Biếm Họa',
            self::_COMIC=>'List news Truyện Tranh',
            self::_LIST_CHARACTER=>'List Nhân Vật',
            self::_LEFT_AD=>'Left Ad',
        ];
    }
    public static function getTerm(){
        $list_terms = TtcHelpers::getListTerms();
        $arr =[];
        if(!empty($list_terms)){
            foreach ($list_terms as $key => $val) {
                if ($val['parent'] == getenv('TTC_TERM_VIDEO')) {
                    unset($key);
                } elseif ($val['id'] == getenv('TTC_TERM_TRUYEN_TRANH')) {
                    unset($key);
                } elseif ($val['id'] == getenv('TTC_TERM_BIEM_HOA')) {
                    unset($key);
                }
                else {
                    array_push($arr, $val);
                }
            }
            unset($arr[0]);
            return $arr;
        }
    }
}