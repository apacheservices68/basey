<?php
namespace backend\modules\content\widgets;

use common\models\Article;
use common\models\ArticleCategory;
use common\models\Term;
use common\traits\FormAjaxValidationTrait;
use yii\base\ExitException;
use yii\base\Widget;
use yii\web\NotFoundHttpException;

/**
 * Class ArticleUpdateWidget
 *
 * @version 1.0
 * @author Banh Vinh <apacheservices68@gmail.com>
 * @package backend\modules\content\widgets
 */
class ArticleUpdateWidget extends Widget
{
    use FormAjaxValidationTrait;

    /**
     * @var int
     */
    public $id;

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
     * @throws NotFoundHttpException
     */
    public function run()
    {
        if ($this->visible) {
            $this->renderContent();
        }
    }


    /**
     * @return string
     * @throws ExitException
     * @throws NotFoundHttpException
     */
    protected function renderContent()
    {
        $article = $this->findModel($this->id);

        $this->performAjaxValidation($article);

        if ($article->load(q()->post()) && $article->save()) {
            return z()->controller->redirect(['index']);
        }

        $article->published_at = date('Y-m-d H:i:s', $article->published_at);

        echo $this->render('update', [
            'model' => $article,
            'terms' => Term::find()->orderBy(['taxonomy_id' => SORT_ASC, 'name' => SORT_ASC])->asArray()->all(),
            'categories' => ArticleCategory::find()->active()->all(),
        ]);
    }

    /**
     * @param integer $id
     *
     * @return Article the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel(int $id)
    {
        if (($model = Article::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');

    }
}