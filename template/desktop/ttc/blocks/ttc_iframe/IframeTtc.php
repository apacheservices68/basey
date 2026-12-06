<?php
/**
 * Created by PhpStorm.
 * User: thanhdanpc
 * Date: 20/09/2018
 * Time: 10:29
 */
namespace template\desktop\ttc\blocks\ttc_iframe;

use common\components\constants\object\Constant;
use common\components\zyz\ZyzHelpers;
use template\components\ttc\TtcHelpers;
use zyz\s3_inteface\components\Widget;
use template\constants\ttc\TtcConstants;
use  template\desktop\ttc\blocks\ttc_iframe\ConstantIframe;

class IframeTtc extends Widget
{
    //Do not delete these attr block, page and errors
    public $id='ttc_iframe';
    public $block=null;
    public $page=null;
    public $errors=array();
    public $layout_asset='';

    public $nameBlock;
    public $number1;
    public $number2;
    public $number3;
    public $chose;
    public $page_id=62;
    /**
     * @param $params
     */
    public function setParams($params)
    {
        $this->number1= isset($params['number1']) ? $params['number1'] : '';
        $this->number2= isset($params['number2']) ? $params['number2'] : '';
        $this->number3= isset($params['number3']) ? $params['number3'] : '';
        $this->chose= isset($params['chose']) ? $params['chose'] : '';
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
            $basePath = '@template/desktop/ttc/blocks/' . $this->id . '/views/';
            $order_1 = !empty($this->number1) ? $this->number1 : 1;
            $order_2 = !empty($this->number2) ? $this->number2 : 1;
            $order_3 = !empty($this->number3) ? $this->number3 : 1;
            $number = $order_1 +$order_2+$order_3;
            $list = TtcHelpers::getListByVeldette($this->page_id, TtcConstants::TYPE_TERM_PREFIX.'-1', getenv('TTC_APP_ID'), 1, $number, []);
            if(!empty($list)) {
                $list_1 = array_slice($list, 0, $order_1);
                $list_2 = array_slice($list, $order_1, $order_2);
                $list_3 = array_slice($list, $order_2 + $order_1, $order_3);
            }else{
                $list_1 = z()->dbHelper->getListByTerm(-1, -1, $order_1, 1, [-1, time()], [], getenv('TTC_APP_ID'));
                $ext_object['object'][] = isset($list_1[0]['id']) ? $list_1[0]['id'] : '';
                $list_2 = z()->dbHelper->getListByTerm(-1, -1, $order_1, 1, [-1, time()], $ext_object,getenv('TTC_APP_ID'));
                $ext_object['object'][] = isset($list_2[0]['id']) ? $list_2[0]['id'] : '';
                $list_3 = z()->dbHelper->getListByTerm(-1, -1, ($order_3+1), 1, [-1, time()], $ext_object,getenv('TTC_APP_ID'));
            }
            if($this->chose==ConstantIframe::IFRAME){
                $data =[
                    'list'=>!empty($list_1) ? $list_1 : array(),
                    'list2'=>!empty($list_2) ? $list_2 : array(),
                    'list3'=>!empty($list_3) ? $list_3 : array()
                ];
                $outputRender = $basePath .ConstantIframe::IFRAME;
                echo $this->render($outputRender,['data'=>$data]);
            }elseif ($this->chose==ConstantIframe::IFRAME_2){
                $data =[
                    'list'=>!empty($list_1) ? $list_1 : array(),
                    'list2'=>!empty($list_2) ? $list_2 : array(),
                    'list3'=>!empty($list_3) ? $list_3 : array()
                ];
                $outputRender = $basePath .ConstantIframe::IFRAME_2;
                echo $this->render($outputRender,['data'=>$data]);
            }else{
                $data =[
                    'list'=>!empty($list_1) ? $list_1 : array()
                ];
                $outputRender = $basePath .ConstantIframe::IFRAME_TABLET;
                echo $this->render($outputRender,['data'=>$data]);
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
            'number1'=>'Nổi bật 1',
            'number2'=>'Nổi bật 2',
            'number3'=>'Nổi bật 3',
            'chose'=>'Chọn iframe',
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