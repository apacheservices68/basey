<?php

namespace template\desktop\defaults\blocks\html;

use lib\single\ZyzHelpers;
use template\widgets\BlockRenderTemplateWidget;
use yii\base\Widget;
use yii\web\NotFoundHttpException;

class HtmlBlock extends Widget
{
	//Do not delete these attr block, page and errors
	public $id='html';
	public $block=null;
	public $errors=array();
	public $page=null;
	public $layout_asset='';

	//HTML attribute
	public $html;



	public function setParams($params){
		$this->html=isset($params['html']) ? $params['html'] : '';
	}

	public function run()
	{
		$this->renderContent();
	}


	protected function renderContent()
	{
		if(isset($this->block) && ($this->block!=null)){
			//Set Params from Block Params
            try {
                $params=ZyzHelpers::b64_serialize_decode($this->block['params']);
                $this->setParams($params);
                echo $this->render(BlockRenderTemplateWidget::setRenderOutput($this), []);;
            } catch (NotFoundHttpException $e) {
                echo 'null';
            }
        } else {
			echo '';
		}
	}

	public function validate(){
		if($this->html==""){
			$this->errors['html']=t('site','HTML content is required');
			return false ;
		}
		else
			return true ;
	}

	public function params()
	{
		return array(
			'html' => t('site','Html Content'),
		);
	}

	public function beforeBlockSave(){
		return true;
	}

	public function afterBlockSave(){
		return true;
	}
}