<?php
namespace frontend\controllers;

use common\components\frontend\FrontendController;
use yii\filters\VerbFilter;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;

/**
 * Class ViewController
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 * @version 2.0
 * @package frontend\controllers
 */
class ViewController extends FrontendController
{
    public $defaultAction = 'index';

    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'render' => ['GET','POST'],
                ]
            ]
        ];
    }

    /**
     * @param $slug
     * @return string
     * @throws HttpException
     * @throws NotFoundHttpException
     */
    public function actionIndex($slug): string
    {
        $slug = $slug && !\is_array($slug) ? fn_clean_input(plainText($slug)) : false;
        if($slug)
        {
            if(null !== q()->get('ajax'))
                return parent::renderPageSlug('detail');
            else{
                return parent::renderPageSlug(detectPageSlug('detail'));
            }
        }else{
            throw new NotFoundHttpException(t('backend', 'Oops! Page not found!'));
        }
    }


}
