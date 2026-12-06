<?php
/**
 * Created by PhpStorm.
 * User: khanh
 * Date: 19/04/2018
 * Time: 09:22
 */

namespace template\mobile\ttcv2\blocks\ttc_mobile_create_html;

use common\components\zyz\ZyzHelpers;
use common\widgets\BlockRenderWidget;
use template\widgets\BlockRenderTemplateWidget;
use yii\base\Widget;

class TtcMobileCreateHtmlBlock extends Widget
{
	//Do not delete these attr block, page and errors
	public $id='ttc_mobile_create_html';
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
			$params=ZyzHelpers::b64_serialize_decode($this->block['params']);
			$this->setParams($params);
            echo $this->render(BlockRenderTemplateWidget::setRenderOutput($this),[]);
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