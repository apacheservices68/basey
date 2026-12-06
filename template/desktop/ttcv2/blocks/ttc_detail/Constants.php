<?php
/**
 * @author : Qhoi
 * @time ../11/2019
 * @package : template\desktop\ttcv2
 */
namespace template\desktop\ttcv2\blocks\ttc_detail;

class Constants
{


    const TYPE_LIST_MOST_VIEW_24H = 'list_most_view_24h';
    const SELECT_CONTENT='_select';
    const SELECT_CONTENT_VIDEO='_select_video';
//    VIEW FOLDER
    const VIEW_HEADER = '_header';
    const VIEW_RELATED = '_related';
    const VIEW_CONTENT_DEFAULT = '_content_default';
//    VIEW TYPE FOLDER
    const BIEMHOA='_biemhoa';
    const BIEMHOA_ONEPIC='_biemhoa_onepic';
    const OBJECT_CHILD='_object_child';
    const COMIC_VIEWS='_comic';
    const VIEW_DEFAULT='_default';

    public static function getChose()
    {
        return [
            self::VIEW_HEADER => 'Detail Header',
            self::SELECT_CONTENT => 'Detail Content',
            self::SELECT_CONTENT_VIDEO => 'Detail Content Video',
            self::VIEW_RELATED => 'Detail Related',
        ];
    }
    public static function getTermbyOtherTerm($Termid){
        switch ($Termid){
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