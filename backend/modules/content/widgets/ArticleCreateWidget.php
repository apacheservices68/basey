<?php

namespace backend\modules\content\widgets;

use common\models\Article;
use common\models\ArticleCategory;
use common\models\Term;
use common\traits\FormAjaxValidationTrait;
use Yii;
use yii\base\ExitException;

/**
 * Class ArticleCreateWidget
 *
 * @version 1.0
 * @author  Vinh Banh <apacheservices68@gmail.com>
 * @package backend\modules\content\widgets
 */
class ArticleCreateWidget extends \yii\base\Widget
{
    use FormAjaxValidationTrait;

    /**
     * @var bool
     */
    public $visible = true;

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
     * @throws ExitException
     */
    protected function renderContent()
    {
        $article = new Article();
        $this->performAjaxValidation($article);
        if ($article->load(q()->post()) && $article->save()) {
            return z()->controller->redirect(['index']);
        }
        echo $this->render('create', [
            'model'      => $article,
            'terms'      => Term::find()->orderBy(['taxonomy_id' => SORT_ASC, 'name' => SORT_ASC])->asArray()->all(),
            'categories' => ArticleCategory::find()->active()->all(),
        ]);
    }
}