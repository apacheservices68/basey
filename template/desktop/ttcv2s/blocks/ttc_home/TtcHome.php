<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\desktop\ttcv2
 */
namespace template\desktop\ttcv2s\blocks\ttc_home;

use common\components\zyz\ZyzHelpers;
use template\components\TemplateHelpers;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;
use zyz\s3_inteface\components\Widget;

class TtcHome extends Widget
{
    //Do not delete these attr block, page and errors
    public $id='ttc_home';
    public $block=null;
    public $page=null;
    public $errors=array();
    public $layout_asset='';
    public $nameBlock;
    public $number = 8;
    public $choice;
    public $term;
    public $char_num;
    public $number1;
    /**
     * @param $params
     */
    public function setParams($params)
    {
        $this->number= isset($params['number']) ? $params['number'] : 15;
        $this->number1= isset($params['number1']) ? $params['number1'] : 5;
        $this->choice= isset($params['choice']) ? $params['choice'] : '';
        $this->term= isset($params['term']) ? $params['term'] : '';
        $this->char_num = isset($params['char_num']) ? $params['char_num'] : '';
    }
    public function getPages()
    {
        return array($this->page, $this->block);
    }
    public function run()
    {
        $this->renderContent();
    }
    /**
     * @throws HttpException
     */
    protected function renderContent()
    {
        if(isset($this->block) && ($this->block!=null)) {
            //Start working with tt_content_detail here
            $params = ZyzHelpers::b64_serialize_decode($this->block['params']);
            $this->setParams($params);
            $basePath = '@template/desktop/ttcv2s/blocks/' . $this->id . '/views/';
            $homeid= z()->dbHelper->getKeyStorageItem('backend.home.page.id');
            $views = array_search ($this->choice, Constants::getChose());
            $list = TtcHelpers::getListByVeldette($homeid, TtcConstants::TYPE_TERM_PREFIX.'-1', getenv('TTC_APP_ID'), 1, $this->number, []);

            switch ($views) {
                case Constants::TOP_SLIDE :
                    if(!empty($list)){
                        #list 15 get 10 [5,6,7,8,9,10,11,12,13,14,15]
                        $list1= array_slice($list,$this->number1);
                        $outputRender = $basePath .Constants::TOP_SLIDE;
                        echo $this->render($outputRender,['data' => $list1]);
                    }
                    break;
                case Constants::FEATURE :
                    if(!empty($list)){
                        #list 15 get 5 [0,1,2,3,4]
                        $list2 = array_slice($list, 0, $this->number1);
                        $outputRender = $basePath .Constants::FEATURE;
                        echo $this->render($outputRender,['data'=>$list2]);
                    }
                    break;
                case Constants::BIEM_HOA :
                    $list_bh = z()->dbHelper->getListByTerm(getenv('TTC_TERM_BIEM_HOA'), -1, 30, 1, array(-1, time()), [], getenv('TTC_APP_ID'));
                    $charArrayId=[];
                    if(!empty($list_bh)){
                        foreach ($list_bh as $key=>$val){
                            #Lay tat ca id cua character trong getListByTerm biemhoa
                            array_push($charArrayId,$val['character_id']);
                        }
                    }
                    $charArrayList=[];
                    #dem cac id bi trung lap se co dang key, value (key= characterid, value =so lan trung lap)
                    $list_char=  array_count_values($charArrayId);
                    foreach ($list_char as $k=>$c){
                        #duyet mang $list_char va chi lay key
                        $character = z()->dbHelper->getCharacterById($k);
                        if(!empty($character)){
                            array_push($charArrayList,$character);
                        }
                    }
                     $list = $this->getdatabyTermid($homeid,getenv('TTC_TERM_BIEM_HOA'),$this->number);
                     $outputRender = $basePath .Constants::BIEM_HOA;
                     echo $this->render($outputRender,['data'=>$list,'list_char'=>$charArrayList]);
                    break;
                case Constants::TIN_TUC :
                    $list = $this->getdatabyTermid($homeid,'-1',$this->number);
                    $outputRender = $basePath .Constants::TIN_TUC;
                    echo $this->render($outputRender,['data'=>$list]);
                    break;
                case Constants::VIDEO :
                    $list = $this->getdatabyTermid($homeid,getenv('TTC_TERM_VIDEO'),$this->number);
                    $videos = ZyzHelpers::recurFetchMedia($list[0]['resources'][0]);
//                    $videos[0]['resource_id']
//                    $videos[0]['resource_path']
                    $vccData = z()->dbHelper->getVccResourceByRsId($videos[0]['resource_id']);
                    $content = !empty($list) ? TemplateHelpers::getContentVideo($list[0]) : '';
                    $outputRender = $basePath .Constants::VIDEO;
                    echo $this->render($outputRender,['data'=>$list,'media'=>$content]);
                    break;
                case Constants::TRUYEN_TRANH :
                    $list = $this->getdatabyTermid($homeid,getenv('TTC_TERM_TRUYEN_TRANH'),$this->number);
                    $outputRender = $basePath .Constants::TRUYEN_TRANH;
                    echo $this->render($outputRender,['data'=>$list]);
                    break;
                case Constants::GIAI_TRI :
                    $list = $this->getdatabyTermid($homeid,getenv('TTC_TERM_GIAI_TRI'),$this->number);
                    $outputRender = $basePath .Constants::GIAI_TRI;
                    echo $this->render($outputRender,['data'=>$list]);
                    break;
                case Constants::SUC_KHOE :
                    $list = $this->getdatabyTermid($homeid,getenv('TTC_TERM_SUC_KHOE'),$this->number);
                    $outputRender = $basePath .Constants::SUC_KHOE;
                    echo $this->render($outputRender,['data'=>$list]);
                    break;
                case Constants::DOI_CUOI :
                    $list = $this->getdatabyTermid($homeid,getenv('TTC_TERM_DOI_CUOI'),$this->number);
                    $outputRender = $basePath .Constants::DOI_CUOI;
                    echo $this->render($outputRender,['data'=>$list]);
                    break;
                case Constants::ZOI_TRE :
                    $list = $this->getdatabyTermid($homeid,getenv('TTC_TERM_ZIOI_TRE'),$this->number);
                    $outputRender = $basePath .Constants::ZOI_TRE;
                    echo $this->render($outputRender,['data'=>$list]);
                    break;
                default:
                    break;
            }
        } else {
            echo "";
        }
    }
    public function validate()
    {
        return true;
    }

    public function params()
    {
        return [
            'number'=>'Number',
            'number1'=>'Number Feature',
            'choice'=>'Chọn Block',
            'term'=>'Chọn Term',
            'char_num'=>'Character Number'
        ];
    }
    public function getdatabyTermid($homeid,$term_id,$number=5)
    {
        $list = TtcHelpers::getListByVeldette($homeid, TtcConstants::TYPE_TERM_PREFIX.$term_id, getenv('TTC_APP_ID'), 1, $number, []);
        return $list;
    }
    public function beforeBlockSave()
    {
        return true;
    }

    public function afterBlockSave()
    {
        return true;
    }
}