<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 21/12/2018
 * Time: 16:41
 */
namespace template\desktop\ttr\blocks\ttr_menu;

use common\components\zyz\ZyzHelpers;
use template\widgets\BlockRenderTemplateWidget;
use kartik\base\Widget;

class TtrMenuBlock extends Widget
{
//Do not delete these attr block, page and errors
    public $id='ttr_menu';
    public $block=null;
    public $errors=array();
    public $page=null;
    public $layout_asset='';


    public function setParams($params){
        return;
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
            echo $this->render(BlockRenderTemplateWidget::setRenderOutput($this) );
        } else {
            echo '';
        }

    }

    public function validate(){
        return true;
    }

    public function params()
    {
        return [];
    }

    public function beforeBlockSave(){
        return true;
    }

    public function afterBlockSave(){
        return true;
    }
}