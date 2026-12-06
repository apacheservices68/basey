<?php

declare(strict_types=1);

namespace backend\modules\pb\controllers;

use backend\modules\pb\models\pb\AppSearch;
use common\models\App;
use common\traits\FormAjaxValidationTrait;
use Yii;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * Apps = sites. Maps a domain to the app slug that prefixes page slugs ("news" => "news-home").
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class AppController extends Controller
{
    use FormAjaxValidationTrait;

    public function behaviors(): array
    {
        return ['verbs' => ['class' => VerbFilter::class, 'actions' => ['delete' => ['post']]]];
    }

    public function actionIndex()
    {
        $model = new App(['status' => App::STATUS_ACTIVE]);
        $this->performAjaxValidation($model);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        $search = new AppSearch();
        return $this->render('index', [
            'model' => $model,
            'searchModel' => $search,
            'dataProvider' => $search->search(Yii::$app->request->queryParams),
        ]);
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
        $this->find($id)->delete();
        return $this->redirect(['index']);
    }

    private function find(int $id): App
    {
        return App::findOne($id) ?? throw new NotFoundHttpException('The requested app does not exist.');
    }
}
