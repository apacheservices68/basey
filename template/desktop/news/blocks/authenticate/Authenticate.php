<?php

namespace template\desktop\news\blocks\authenticate;

use common\components\data\ConstantDefine;
use Exception;
use lib\single\ZyzHelpers;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;
use template\desktop\news\models\DataForm;
use template\widgets\BlockRenderTemplateWidget;
use yii\base\DynamicModel;
use yii\base\Widget;
use yii\validators\EachValidator;


/**
 * Class Featured
 * @version 1.0
 * @author  Banh Vinh <apacheservices68@gmail.com>
 * @package template\desktop\news\blocks\authenticate
 */
class Authenticate extends Widget
{
    //Do not delete these attr block, page and errors
    public $id = 'authenticate';
    public $block = null;
    public $errors = [];
    public $page = null;
    public $layout_asset = '';
    public $visible = true;
    public $types ;


    /**
     * @param $params
     */
    public function setParams($params)
    {
        $this->types = isset($params['types']) ? $params['types'] : null;
    }

    public static function getTypes(){
        return [
            '-1'         => t('template' , 'Choose view types'),
            'signin.php' => t('template','Sign In'),
            'signup.php' => t('template','Sign Up'),
        ];
    }

    /**
     * @return array
     */
    public function getPages(): array
    {
        return array($this->page, $this->block);
    }

    /**
     * @return string|void|null
     * @throws Exception
     */
    public function run()
    {
        if ($this->visible) {
            return $this->renderContent();
        }
        return null;
    }

    /**
     *
     * @throws Exception
     */
    protected function renderContent()
    {
        if (isset($this->block) && ($this->block != null)) {
            $params = ZyzHelpers::b64_serialize_decode($this->block['params']);
            $this->setParams($params);
            echo $this->render(BlockRenderTemplateWidget::setRenderOutput($this), []);
        } else {
            echo '';
        }
    }


    /**
     * Custom validators
     */
    public function validate(): bool
    {
        return true;
    }

    public function params(): array
    {
        return [
            'types'   => t('template', 'Types'),
        ];
    }

    /**
     * @return bool
     */
    public function beforeBlockSave(): bool
    {
        return true;
    }


    /**
     * @return bool
     */
    public function afterBlockSave(): bool
    {
        return true;
    }
}