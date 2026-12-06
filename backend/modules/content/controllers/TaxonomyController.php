<?php

declare(strict_types=1);

namespace backend\modules\content\controllers;

use backend\modules\content\models\TaxonomySearch;
use common\models\Taxonomy;
use common\traits\FormAjaxValidationTrait;
use Yii;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * Taxonomies group terms (id 1 = default categories). The form to create one sits on the list page.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class TaxonomyController extends Controller
{
    use FormAjaxValidationTrait;

    public function behaviors(): array
    {
        return ['verbs' => ['class' => VerbFilter::class, 'actions' => ['delete' => ['post']]]];
    }

    public function actionIndex()
    {
        $model = new Taxonomy(['type' => 'category', 'lang' => 1]);
        $this->performAjaxValidation($model);
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }
        $search = new TaxonomySearch();
        return $this->render('index', ['model' => $model, 'searchModel' => $search, 'dataProvider' => $search->search(Yii::$app->request->queryParams)]);
    }

    public function actionUpdate(int $id)
    {
        $model = $this->find($id);
        $this->performAjaxValidation($model);
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }
        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete(int $id)
    {
        $model = $this->find($id);
        # 12062026 Deleting a taxonomy with terms would orphan them (and their article links).
        if ($model->getTerms()->exists()) {
            Yii::$app->session->setFlash('alert', ['body' => Yii::t('backend', 'This taxonomy still has terms, delete or move them first.'), 'options' => ['class' => 'alert-danger']]);
        } else {
            $model->delete();
        }
        return $this->redirect(['index']);
    }

    private function find(int $id): Taxonomy
    {
        return Taxonomy::findOne($id) ?? throw new NotFoundHttpException('The requested taxonomy does not exist.');
    }
}
