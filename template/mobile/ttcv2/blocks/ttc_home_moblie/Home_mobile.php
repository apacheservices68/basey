<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\mobile\ttcv2
 */
namespace template\mobile\ttcv2\blocks\ttc_home_moblie;

use common\components\zyz\ZyzHelpers;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;
use zyz\s3_inteface\components\Widget;



class Home_mobile extends Widget
{
    //Do not delete these attr block, page and errors
    public $id='ttc_home_moblie';
    public $block=null;
    public $page=null;
    public $errors=array();
    public $layout_asset='';

    public $nameBlock;
    public $number;
    public $choice;
    public $term;
    /**
     * @param $params
     */
    public function setParams($params)
    {
        $this->number= isset($params['number']) ? $params['number'] : '';
        $this->choice= isset($params['choice']) ? $params['choice'] : '';
        $this->term= isset($params['term']) ? $params['term'] : '';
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
            $basePath = '@template/mobile/ttcv2/blocks/' . $this->id . '/views/';
            $page_id= TtcHelpers::getPageid($this->page);
            $data = TtcHelpers::getListByVeldette($page_id, TtcConstants::TYPE_TERM_PREFIX.$this->term, getenv('TTC_APP_ID'), 1, $this->number, []);
                switch ($this->choice) {
                    case Constants::FEATURE:
                        $list = TtcHelpers::getListByVeldette($page_id, TtcConstants::TYPE_TERM_PREFIX.'-1', getenv('TTC_APP_ID'), 1, $this->number, []);
                        $outputRender = $basePath .Constants::FEATURE;
                        echo $this->render($outputRender,['data'=>$list]);
                        $cat = env('ANALYSIS_CALLPAGE');
                        $id  = (!empty($this->page) && isset($this->page['page_id']))  ? $this->page['page_id'] : '';
                        $obj = $cat . $id;
                        echo echoImageTracker($cat, $obj);
                        break;
                    case Constants::VIDEO:
                        $outputRender = $basePath .Constants::VIDEO;
                        echo $this->render($outputRender,['data'=>$data,'term'=>$this->term]);
                        break;
                    case Constants::CARICATURE:
                        $outputRender = $basePath .Constants::CARICATURE;
                        echo $this->render($outputRender,['data'=>$data,'term'=>$this->term]);
                        break;
                    case Constants::NEWSFUN:
                        $outputRender = $basePath .Constants::NEWSFUN;
                        echo $this->render($outputRender,['data'=>$data,'term'=>$this->term]);
                        break;
                    case Constants::PICSTORY:
                        $outputRender = $basePath .Constants::PICSTORY;
                        echo $this->render($outputRender,['data'=>$data,'term'=>$this->term]);
                        break;
                    case Constants::HEALTH:
                        $outputRender = $basePath .Constants::HEALTH;
                        echo $this->render($outputRender,['data'=>$data,'term'=>$this->term]);
                        break;
                    case Constants::CUSTOMBLOCK:
                        $outputRender = $basePath .Constants::CUSTOMBLOCK;
                        echo $this->render($outputRender,['data'=>$data,'term'=>$this->term]);
                        break;
                    default:
                        break;
                }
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
            'term'=>'Chọn Term'
        ];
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