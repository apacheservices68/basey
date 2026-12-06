<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\desktop\ttcv2
 */
namespace template\desktop\ttcv2\blocks\ttc_home;

use template\components\ttc\TtcHelpers;

class Constants
{
    const TOP_FEATURE = '_top_feature';
    const FEATURE = '_feature';
    const BIEMHOA = '_biemhoa';
    const VIDEO = '_video';
    const TINTUC_CUOI ='_tintuc';
    const TRUYEN_TRANH ='_truyentranh';
    const HEALTH ='_health';
    const OTHER_TERM ='_other_term';

    public static function getChose()
    {
        return [
            self::TOP_FEATURE => 'Top Feature',
            self::FEATURE=>'Feature',
            self::BIEMHOA=>'Biếm Họa',
            self::VIDEO=>'Video',
            self::TINTUC_CUOI=>'Tin Tức Cười',
            self::TRUYEN_TRANH=>'Truyện Tranh',
            self::HEALTH=>'Sức khỏe',
            self::OTHER_TERM=>'Chuyên Mục Khác',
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