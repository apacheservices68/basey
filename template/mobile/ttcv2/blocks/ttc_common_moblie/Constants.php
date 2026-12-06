<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\mobile\ttcv2
 */
namespace template\mobile\ttcv2\blocks\ttc_common_moblie;


use common\models\term\Term;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;

class Constants
{
    const FEATURE_SLIDER= '_feature_slider';
    const LISTCHILD= '_list_child';
    const LISTCHARACTER = '_list_char';

    const SLIDED_HOME ='_slider_home';
    const SLIDER_BH='_slider_biemhoa';
    const SLIDER_COMIC='_slider_comic';
    const SLIDER_LIST='_slider_list';
    const DETAIL_PAGE= 'ttc/post';
    const DETAIL_VIDEO= 'ttc/video/post-video';
    const LIST_ALL_TERM='list_all_term';
    const LIST_BY_TERM='list_by_term';
    public static function getChose()
    {
        return [
            self::FEATURE_SLIDER => 'Feature Slider',
            self::LISTCHILD => 'List Child',
            self::LISTCHARACTER => 'List Character',
        ];
    }
    public static function getListType(){
        return [
            self::LIST_ALL_TERM =>'List Tin All Cate',
            self::LIST_BY_TERM =>'List Tin theo Cate '
        ];
    }
    public static function getChosePage(){
        return [
            self::SLIDED_HOME  => 'Feature Slider Home',
            self::SLIDER_BH  => 'Feature Slider Biếm Họa',
            self::SLIDER_COMIC  => 'Feature Slider COMIC',
            self::SLIDER_LIST => 'Chỉ Slider'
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
}