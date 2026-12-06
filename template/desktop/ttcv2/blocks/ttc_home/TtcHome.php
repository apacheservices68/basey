<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\desktop\ttcv2
 */
namespace template\desktop\ttcv2\blocks\ttc_home;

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
    /**
     * @param $params
     */
    public function setParams($params)
    {
        $this->number= isset($params['number']) ? $params['number'] : '';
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
            $basePath = '@template/desktop/ttcv2/blocks/' . $this->id . '/views/';
            $homeid= z()->dbHelper->getKeyStorageItem('backend.home.page.id');
            $list = TtcHelpers::getListByVeldette($homeid, TtcConstants::TYPE_TERM_PREFIX.'-1', getenv('TTC_APP_ID'), 1, $this->number, []);
            switch ($this->choice) {
                case Constants::TOP_FEATURE :
                    if(!empty($list)){
                        #list 8 get 5 [3,4,5,6,7]
                        $list1= array_slice($list,3);
                        $outputRender = $basePath .Constants::TOP_FEATURE;
                        echo $this->render($outputRender,['data' => $list1]);
                    }
                    break;
                case Constants::FEATURE :
                    if(!empty($list)){
                        #list 8 get 3 [0,1,2]
                        $list2 = array_slice($list, 0, 3);
                        $outputRender = $basePath .Constants::FEATURE;
                        echo $this->render($outputRender,['data'=>$list2]);
                    }
                    break;
                case Constants::BIEMHOA :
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
                    $list = TtcHelpers::getListByVeldette($homeid, TtcConstants::TYPE_TERM_PREFIX.getenv('TTC_TERM_BIEM_HOA'), getenv('TTC_APP_ID'), 1, $this->number, []);
                    $outputRender = $basePath .Constants::BIEMHOA;
                    echo $this->render($outputRender,['data'=>$list,'list_char'=>$charArrayList]);
                    break;
                case Constants::VIDEO :
                    $list_video = TtcHelpers::getListByVeldette($homeid, TtcConstants::TYPE_TERM_PREFIX.getenv('TTC_TERM_VIDEO'), getenv('TTC_APP_ID'), 1, $this->number, []);
                    $content = !empty($list_video) ? TemplateHelpers::getContentVideo($list_video[0]) : '';
                    $outputRender = $basePath .Constants::VIDEO;
                    echo $this->render($outputRender,['data'=>$list_video,'media'=>$content]);
                    break;
                case Constants::TINTUC_CUOI :
                    $list_news = TtcHelpers::getListByVeldette($homeid, TtcConstants::TYPE_TERM_PREFIX.getenv('TTC_TERM_TIN_TUC'), getenv('TTC_APP_ID'), 1, $this->number, []);
                    $outputRender = $basePath .Constants::TINTUC_CUOI;
                    echo $this->render($outputRender,['data'=>$list_news]);
                    break;
                case Constants::TRUYEN_TRANH :
                    $list_comic = TtcHelpers::getListByVeldette($homeid, TtcConstants::TYPE_TERM_PREFIX.getenv('TTC_TERM_TRUYEN_TRANH'), getenv('TTC_APP_ID'), 1, $this->number, []);
                    $outputRender = $basePath .Constants::TRUYEN_TRANH;
                    echo $this->render($outputRender,['data'=>$list_comic]);
                    break;
                case Constants::HEALTH :
                    $list = TtcHelpers::getListByVeldette($homeid, TtcConstants::TYPE_TERM_PREFIX.$this->term, getenv('TTC_APP_ID'), 1, $this->number, []);
                    $outputRender = $basePath .Constants::HEALTH;
                    echo $this->render($outputRender,['data'=>$list,'termid'=>$this->term]);
                    break;
                case Constants::OTHER_TERM :
                    $list_Term = !empty($this->term) ? $this->term : '';
                    $term_id = explode(',', $list_Term);
                    if(!empty($term_id)){
                        $term1= !empty($term_id[0]) ? $term_id[0] : '';
                        $term2= !empty($term_id[1]) ? $term_id[1] : '';
                        $term3= !empty($term_id[2]) ? $term_id[2] : '';
                        $list1 = is_numeric((int)$term1) ? $this->getdatabyTermid($homeid,(int)$term1,$this->number) : '';
                        $list2 = is_numeric((int)$term2) ? $this->getdatabyTermid($homeid,(int)$term2,$this->number) : '';
                        $list3 = is_numeric((int)$term3) ? $this->getdatabyTermid($homeid,(int)$term3,$this->number) : '';
                        $outputRender = $basePath .Constants::OTHER_TERM;
                        echo $this->render($outputRender,['list1'=>$list1,'term1'=>$term1,'list2'=>$list2,'term2'=>$term2,'list3'=>$list3,'term3'=>$term3]);
                    }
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