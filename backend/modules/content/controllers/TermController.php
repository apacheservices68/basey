<?php
namespace backend\modules\content\controllers;

use backend\modules\content\models\search\ArticleSearch;
use common\models\term\Term;
use common\traits\FormAjaxValidationTrait;
use yii\filters\VerbFilter;
use yii\web\Controller;

/**
 * Class TermController
 *
 * @version 1.0
 * @author Vinh Banh <apacheservices68@gmail.com>
 * @package backend\modules\content\controllers
 */

class TermController extends Controller
{
    use FormAjaxValidationTrait;

    /** @inheritdoc */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['post'],
                ],
            ],
        ];
    }

    /**
     * @return mixed
     */
    public function actionIndex()
    {
        return $this->render('index',[]);
    }

    /**
     * @return string
     */
    public function actionCreate()
    {
        return $this->render('create',[]);
    }

    /**
     * @return string
     */
    public function actionView()
    {
        return $this->render('view',[]);
    }

    /**
     * @return string
     */
    public function actionUpdate()
    {
        return $this->render('update',[]);
    }

    public function actionDynamic()
    {
        return \common\models\Term::getTermFromTaxonomy(1, true, true);
    }
}