<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\mobile\ttcv2
 */
namespace template\mobile\ttcv2\blocks\ttc_home_moblie;


use common\models\term\Term;
use template\components\ttc\TtcHelpers;

class Constants
{


    const FEATURE = '_feature';
    const HEALTH= '_health';
    const CARICATURE = '_caricature';
    const VIDEO = '_video';
    const NEWSFUN='_newsfun';
    const CUSTOMBLOCK='_customblock';
    const PICSTORY='_picstory';

    public static function getChose()
    {
        return [
            self::FEATURE => 'Feature',
            self::CARICATURE => 'Biếm Họa',
            self::VIDEO => 'Video',
            self::NEWSFUN=>'Tin Tức Cười',
            self::HEALTH=>'Suc Khoe',
            self::CUSTOMBLOCK=>'Custom Block',
            self::PICSTORY=>'Truyện Tranh'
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
            $list = !empty($arr) ? modelToDropdown($arr, 'id', 'name') : array();
            return $list;
        }
    }
}