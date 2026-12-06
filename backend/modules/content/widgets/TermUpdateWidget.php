<?php


namespace backend\modules\content\widgets;


use common\models\Taxonomy;
use common\models\Term;
use common\traits\FormAjaxValidationTrait;
use yii\base\ExitException;
use yii\base\Widget;
use yii\web\NotFoundHttpException;

/**
 * Class TermUpdateWidget
 *
 * @package backend\modules\content\widgets
 * @author Banh Vinh <apacheservices68@gmail.com>
 * @version 1.0
 */
class TermUpdateWidget extends Widget
{
    use FormAjaxValidationTrait;

    /**
     * @var bool
     */
    public $visible  = true;

    public $id;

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
    protected function renderContent()
    {
        $layout_path = '@backend/views/layouts/';
//        $layout_path = '@backend/views/layouts/';
//        $model = new Term();
//        $tax_list = [0 => t('backend','No')];
//        if ($model->load(q()->post()) && $model->save()) {
//            if (!empty(q()->get('embed'))) {
//                z()->session->setFlash('success', "Create new Term Successfully!");
//            } else {
//                return z()->controller->redirect(bu() . '/content/term/view?id=' . $model->id);
//            }
//        }
//        z()->controller->layout=!empty(q()->get('embed')) ? $layout_path.'clean' : $layout_path.'main';
//        echo $this->render('term/create', [
//            'model' => $model,
//            'tax_list' => $tax_list
//        ]);
        $id = $this->id ? $this->id : 0 ;
        $model = $this->findModel($id);
        $tax_list = [0 => t('backend','No')];
        if ($model->load(q()->post()) && $model->save()) {
            return z()->controller->redirect(bu() . '/content/term/view?id=' . $model->id);
        }
        z()->controller->layout=!empty(q()->get('embed')) ? $layout_path.'clean' : $layout_path.'main';
        echo $this->render('term/update', [
            'model' => $model,
            'tax_list' => $tax_list,
        ]);
    }

    /**
     * @param $id
     * @return Term|null
     * @throws NotFoundHttpException
     */
    protected function findModel($id)
    {
        if (($model = Term::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}