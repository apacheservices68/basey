<?php
namespace backend\modules\content\widgets;

use common\models\Article;
use common\models\ArticleCategory;
use common\models\Term;
use common\traits\FormAjaxValidationTrait;
use yii\base\ExitException;
use yii\base\Widget;

/**
 * Class TermCreateWidget
 * @package backend\modules\content\widgets
 */
class TermCreateWidget extends Widget
{
    use FormAjaxValidationTrait;

    /**
     * @var bool
     */
    public $visible  = true;

    /**
     *
     */
    public function init()
    {

    }

    /**
     * @return string|void
     * @throws ExitException
     */
    public function run()
    {
        if ($this->visible) {
            $this->renderContent();
        }
    }


    /**
     */
    protected function renderContent()
    {
        $layout_path = '@backend/views/layouts/';
        $model = new Term();
        $tax_list = [0 => t('backend','No')];
        if ($model->load(q()->post()) && $model->save()) {
            if (!empty(q()->get('embed'))) {
                z()->session->setFlash('success', "Create new Term Successfully!");
            } else {
                return z()->controller->redirect(bu() . '/content/term/view?id=' . $model->id);
            }
        }
        z()->controller->layout=!empty(q()->get('embed')) ? $layout_path.'clean' : $layout_path.'main';
        echo $this->render('term/create', [
            'model' => $model,
            'tax_list' => $tax_list
        ]);
    }
}