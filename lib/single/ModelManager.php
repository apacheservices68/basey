<?php
namespace lib\single;

use yii\base\Widget;
use yii\db\ActiveRecord;
use yii\web\NotFoundHttpException;
use Yii;
/**
 * Created by PhpStorm.
 *
 * @author Vinh Banh <apacheservices68@gmail.com>
 * @package Abstract class base management widget
 * @version 1.0
 */

class ModelManager extends Widget
{


    public $visible = true;
    public $model= '';
    public $view_path='';
    public $params = [];

    public function init()
    {}

    /**
     * @return string|void
     * @throws NotFoundHttpException
     */
    public function run()
    {
        if ($this->visible) {
            parent::init();
            $this->renderContent();
        }
    }

    /**
     * @throws NotFoundHttpException
     */
    protected function renderContent(){
        $model_name = $this->model;
        if ($model_name != '') {
            $params = [];
            if(!empty($this->params)){
                $params = $this->params;
            }
            $searchModel = new $model_name();
            $dataProvider = $searchModel->search($params);
            $classname = preg_replace("/.*\\\([a-zA-Z_-]+)Search/i", "$1", $model_name);
            $classname = strtolower($classname);
            $render_view = $this->view_path !== '' ? $this->view_path : "{$classname}/{$classname}_form_widget";
            echo $this->render( $render_view ,
                [
                    'dataProvider' => $dataProvider,
                    'searchModel' => $searchModel,
                ]
            );
        } else {
            throw new NotFoundHttpException('Model name is required .');
        }
    }


}