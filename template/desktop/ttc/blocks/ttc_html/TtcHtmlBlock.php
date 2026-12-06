<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 03/01/2019
 * Time: 16:33
 */
namespace template\desktop\ttc\blocks\ttc_html;

use common\components\zyz\ZyzHelpers;
use yii\base\Widget;

class TtcHtmlBlock extends Widget
{
    //Do not delete these attr block, page and errors
    public $id='ttc_html';
    public $block=null;
    public $errors=array();
    public $page=null;
    public $layout_asset='';

    public $html;

    public function setParams($params){
        $this->html = isset($params['html']) ? $params['html'] : 'header';
    }
    public function run()
    {
        $this->renderContent();
    }


    protected function renderContent()
    {
        if(isset($this->block) && ($this->block!=null)){
            $params = ZyzHelpers::b64_serialize_decode($this->block['params']);
            $this->setParams($params);
            $list =[];
//            $list = z()->dbHelper->getListByTerm(-1, 0, 6, 1, array(-1, time()));
//            print_r($list);exit();
//            $list = z()->getModule('activerecord')->getModule('get')->getArCache->getListByPrior(3, 5, 1);
//            $list = z()->getModule('activerecord')->getModule('get')->getArCache->getListNewest(70, 1);
//            $list = z()->getModule('activerecord')->getModule('get')->getArCache->getListMostView(10, 3);
//            $list = z()->getModule('activerecord')->getModule('get')->getArCache->getListByTerm(5, 0, 5, 1);
//            $list = z()->getModule('activerecord')->getModule('get')->getArCache->setObjectFake(5, 0, 5, 1);
//            $list = z()->getModule('activerecord')->getModule('get')->getArCache->getObjectById(360);
//            print_r($list);exit();
            //Set Params from Block Params
            echo $this->render($this->html, [
                'list' => $list
            ]);
        } else {
            echo '';
        }

    }

    public function validate(){
        return true;
    }

    public function params()
    {
        return [
            'html' => t('page', 'html' )
        ];
    }

    public function beforeBlockSave(){
        return true;
    }

    public function afterBlockSave(){
        return true;
    }
}