<?php

namespace frontend\controllers;

use common\components\frontend\FrontendController;
use common\models\Page;
use Yii;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;

/**
 * Class PageController
 * 
 * @author Banh Vinh <apacheservices68@gmail.com>
 * @version 2.0
 * @package frontend\controllers
 */
class PageController extends FrontendController
{
    public $defaultAction = 'view';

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
    public function actionView($slug): string
    {
        $slug = $slug && !\is_array($slug) ? fn_clean_input(plainText($slug)) : false;

        if($slug)
        {
            if(null !== q()->get('ajax'))
                return parent::renderPageSlug($slug);
            else{
                # 12062026 Page-builder first; fall back to the static Page table when no builder page exists.
                try {
                    return parent::renderPageSlug(detectPageSlug($slug));
                } catch (HttpException $e) {
                    if ((int)$e->statusCode !== 404 || !($page = $this->findStaticPage($slug))) {
                        throw $e;
                    }
                    return $this->render($this->resolveView($page->view), ['model' => $page]);
                }
            }
        }else{
            throw new NotFoundHttpException(t('backend', 'Oops! Page not found!'));
        }
    }

    /**
     * Published static page by slug, or null.
     */
    # 12062026 Use the page's own template only when that view file exists.
    private function resolveView(?string $name): string
    {
        $ok = $name !== null && preg_match('/^[A-Za-z][\w\-]*$/', $name) === 1
            && is_file($this->getViewPath() . DIRECTORY_SEPARATOR . $name . '.php');
        return $ok ? $name : 'view';
    }

    private function findStaticPage(string $slug): ?Page
    {
        # 12062026 Static pages live in MySQL only; when the domain is locked to a feed provider an unknown slug is a plain 404.
        if (\Yii::$app->db instanceof \common\components\feed\LockedConnection) {
            return null;
        }
        return Page::find()->where(['slug' => $slug, 'status' => Page::STATUS_PUBLISHED])->one();
    }

//    public function actionView($slug)
//    {
//        $model = Page::find()->where(['slug' => $slug, 'status' => Page::STATUS_PUBLISHED])->one();
//        if (!$model) {
//            throw new NotFoundHttpException(Yii::t('frontend', 'Page not found'));
//        }
//
//        $viewFile = $model->view ?: 'view';
//        return $this->render($viewFile, ['model' => $model]);
//    }
}
