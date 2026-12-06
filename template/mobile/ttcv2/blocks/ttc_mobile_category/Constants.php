<?php
/**
 * @author : Loi Nguyen
 * @time ../11/2019
 * @package : template\mobile\ttcv2
 */
namespace template\mobile\ttcv2\blocks\ttc_mobile_category;

use template\components\ttc\TtcHelpers;

class Constants
{
    const FEATURE = '_feature';
    const NEWEST_LIST_CATEGORY = '_newest_list_category';
    const NEWEST_LIST_CATEGORY_VIDEO = '_newest_list_category_video';

    public static function getChose()
    {
        return [
            self::FEATURE => 'Feature',
            self::NEWEST_LIST_CATEGORY => 'Newest List category',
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
            $list = !empty($arr) ? modelToDropdown($arr, 'id', 'name') : array();
            return $list;
        }
    }
}