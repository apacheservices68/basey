<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 24/12/2018
 * Time: 10:41
 */
namespace template\desktop\ttr\blocks\ttr_search;

use common\components\zyz\ZyzHelpers;
use template\widgets\BlockRenderTemplateWidget;
use yii\base\Widget;
use template\desktop\ttr\blocks\ttr_search\TtrSearchConstant;

class TtrSearchBlock extends Widget
{
    //Do not delete these attr block, page and errors
    public $id='tt_search';
    public $block=null;
    public $errors=array();
    public $page=null;
    public $layout_asset='';

    public $display_device;

    public function setParams($params){
        $this->display_device = isset($params['display_device']) ? $params['display_device'] : TtrSearchConstant::DISPLAY_DEVICE_DESKTOP;
    }
    public function run()
    {
        $this->renderContent();
    }


    protected function renderContent()
    {
        if(isset($this->block) && ($this->block!=null)){
            $params = ZyzHelpers::b64_serialize_decode($this->block['params']);
            //Set Params from Block Params
            $this->setParams($params);
            switch ($this->display_device){
                case TtrSearchConstant::DISPLAY_DEVICE_DESKTOP:
                    echo $this->render('search_desktop');
                case TtrSearchConstant::DISPLAY_DEVICE_MOBILE:
                    echo $this->render('search_mobile');
            }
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
            'display_device' => t('page', 'display_device' )
        ];
    }

    public function beforeBlockSave(){
        return true;
    }

    public function afterBlockSave(){
        return true;
    }

}