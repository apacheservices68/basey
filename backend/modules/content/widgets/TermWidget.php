<?php


namespace backend\modules\content\widgets;


use backend\modules\content\services\TermUsage;
use common\models\Term;
use common\traits\FormAjaxValidationTrait;
use yii\base\ExitException;
use yii\base\Widget;
use yii\web\NotFoundHttpException;

class TermWidget extends Widget
{
    use FormAjaxValidationTrait;

    /**
     * @var bool
     */
    public $visible  = true;

    public $id ;

    /**
     *
     */
    public function init()
    {

    }

    /**
     * @return string|void
     * @throws NotFoundHttpException
     */
    public function run()
    {
        if ($this->visible) {
            $this->renderContent();
        }
    }


    /**
     * @throws NotFoundHttpException
     */
    public function renderContent()
    {
        $model = $this->findModel($this->id);
        $usage = new TermUsage();
        echo $this->render('term/view', [
            'model' => $model,
            'blocks' => $usage->blocks($model),
            'pages' => $usage->pagesBySlug($model),
        ]);
    }

    /**
     * Finds the Term model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Term the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel(int $id)
    {
        if (($model = Term::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}