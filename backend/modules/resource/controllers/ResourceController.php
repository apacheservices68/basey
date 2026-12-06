<?php
namespace backend\modules\resource\controllers;

use backend\modules\resource\components\ResizeWidget;
use backend\modules\resource\components\ResourceJaxWidget;
use backend\modules\resource\components\UploadLocalStorage;
use backend\modules\resource\components\UploadResourceWidget;
use backend\modules\resource\models\Resource;
use Exception;
use yii\filters\VerbFilter;
use yii\web\Controller;
use Yii;

/**
 * Class ResourceController
 *
 * @package backend\modules\resource\controllers
 * @version 1.0
 */
class ResourceController extends Controller
{

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'image-delete' => ['GET'],
                ],
            ],
        ];
    }

    /**
     * @return string
     */
    public function actionIndex()
    {
        return $this->render('@backend/modules/resource/views/v1/index',[]);
    }

    /**
     * @param $id
     * @param int $tax
     * @return string
     * @throws Exception
     */
    public function actionAjax($id , $tax = 1)
    {
        echo ResourceJaxWidget::widget(['id' => $id , 'tax' => $tax]);
    }


    /**
     * @return string
     */
    public function actionCreate(){
        return $this->render('@backend/modules/resource/views/v1/create',[]);
    }

    /**
     * @param $taxonomy
     * @param int $no_video
     * @throws Exception
     */
    public function actionUpload($taxonomy, $no_video = 0)
    {
        echo UploadResourceWidget::widget(['tax' => $taxonomy, 'no_video' => $no_video]);
    }

    /**
     * @param $id
     * @return false|string
     * @throws \Throwable
     * @throws \yii\db\StaleObjectException
     */
    public function actionImageDelete($id)
    {
        $allowedTime = strtotime(env('RESOURCE_REM_IGNORE_TIMEOUT'));
        if (z()->request->isAjax) {
            $model = Resource::findByPk($id);
            if ($model->creator == z()->user->id && $model->created_at > $allowedTime) {
                if(Resource::deleteAll(['id' => $id])){
                    return json_encode(true);
                }
                return json_encode(false);
            }
        }

        return json_encode(false);
    }

    public function actionResize($img = null)
    {
        if(q()->isAjax) {
            echo ResizeWidget::widget(['img' => $img]);
        } else {
            return $this->render('@backend/modules/resource/views/v1/resize',['img' => $img]);
        }
    }


}