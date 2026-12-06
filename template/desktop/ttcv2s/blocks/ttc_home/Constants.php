<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\desktop\ttcv2
 */
namespace template\desktop\ttcv2s\blocks\ttc_home;

use template\components\ttc\TtcHelpers;

class Constants
{
    const TOP_SLIDE = 'top_slider';
    const FEATURE = 'feature';
    const BIEM_HOA = 'biem_hoa';
    const TIN_TUC = 'tin_tuc';
    const VIDEO = 'video';
    const TRUYEN_TRANH = 'truyen_tranh';
    const GIAI_TRI = 'giai_tri';
    const SUC_KHOE = 'suc_khoe';
    const DOI_CUOI = 'doi_cuoi';
    const ZOI_TRE = 'zoi_tre';
    public static function getChose()
    {
        return [
            self::TOP_SLIDE => 'Top Slider',
            self::FEATURE => 'Feature',
            self::BIEM_HOA => 'Biem Hoa',
            self::TIN_TUC => 'Tin Tuc Cuoi',
            self::VIDEO => 'Video',
            self::TRUYEN_TRANH => 'Truyen Tranh',
            self::GIAI_TRI => 'Giai Tri',
            self::SUC_KHOE => 'Suc Khoe',
            self::DOI_CUOI => 'Doi Cuoi',
            self::ZOI_TRE => 'Zoi Tre',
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