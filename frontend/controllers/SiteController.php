<?php

namespace frontend\controllers;

use cheatsheet\Time;
use common\components\frontend\FrontendController;
use common\sitemap\UrlsIterator;
use frontend\models\ContactForm;
use common\sitemap\SitemapBuilder as Sitemap; # 12062026 Local builder replaces trntv/sitemaped.
use Yii;
use yii\filters\PageCache;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\web\HttpException;
use yii\web\Response;

/**
 * Site controller
 */
class SiteController extends FrontendController
{
    /**
     * @return array
     */
    public function behaviors()
    {
        return [
            [
                'class' => PageCache::class,
                'only' => ['sitemap'],
                'duration' => Time::SECONDS_IN_AN_HOUR,
                # 12062026 Cache per URL; otherwise sitemap.xml, .txt and .gz all shared one cached body.
                'variations' => [Yii::$app->request->getPathInfo()],
            ]
        ];
    }

    /**
     * @inheritdoc
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction'
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null
            ],
            'set-locale' => [
                'class' => 'common\actions\SetLocaleAction',
                'locales' => array_keys(Yii::$app->params['availableLocales'])
            ]
        ];
    }

    /**
     * @return string
     * @throws HttpException
     */
    public function actionIndex()
    {
        # 12062026 Opt-in per app: other domains keep the starter-kit index at "/".
        $slug = detectPageSlug('home');
        $app = explode('-', $slug, 2)[0];
        if ($slug !== 'home' && in_array($app, Yii::$app->params['pageBuilderHomeApps'] ?? [], true)) {
            return parent::renderPageSlug($slug);
        }
        return $this->render('index');
    }

    public function actionDebug(){
        // Retrieve a read-stream
//        return stream_download('1/G-An2pMheJYF_4w_Q32zR3PUmXSQ38B0.png' , '1QFcym5Zz1YrgmUCl1vJQdUaNk8f-TN6T.png');
//        var_dump(Yii::$app->glide->outputImage('/zyz/r/2020/12/02/17134087059_a7ce6586a6_z.jpg', ['w' => 100, 'fit' => 'crop']));die;
        $url  = Yii::$app->glide->createSignedUrl([
            'glide/index',
            'path' => '2/16637497056_73bf29b281_z.jpg',
            'w' => 100,
            'h' => 100,
            'fit' => 'crop'
        ], true);
        $slug = detectPageSlug('home');
    }


    /**
     * @return string|Response
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post())) {
            if ($model->contact(Yii::$app->params['adminEmail'])) {
                Yii::$app->getSession()->setFlash('alert', [
                    'body' => Yii::t('frontend', 'Thank you for contacting us. We will respond to you as soon as possible.'),
                    'options' => ['class' => 'alert-success']
                ]);
                return $this->refresh();
            }

            Yii::$app->getSession()->setFlash('alert', [
                'body' => \Yii::t('frontend', 'There was an error sending email.'),
                'options' => ['class' => 'alert-danger']
            ]);
        }

        return $this->render('contact', [
            'model' => $model
        ]);
    }

    /**
     * @param string $format
     * @param bool $gzip
     * @return string
     * @throws BadRequestHttpException
     */
    public function actionSitemap($format = Sitemap::FORMAT_XML, $gzip = false)
    {
        $links = new UrlsIterator();
        $sitemap = new Sitemap($links);

        Yii::$app->response->format = Response::FORMAT_RAW;

        if ($gzip === true) {
            Yii::$app->response->headers->add('Content-Encoding', 'gzip');
        }

        if ($format === Sitemap::FORMAT_XML) {
            Yii::$app->response->headers->add('Content-Type', 'application/xml');
            $content = $sitemap->toXmlString($gzip);
        } else if ($format === Sitemap::FORMAT_TXT) {
            Yii::$app->response->headers->add('Content-Type', 'text/plain');
            $content = $sitemap->toTxtString($gzip);
        } else {
            throw new BadRequestHttpException('Unknown format');
        }

        $linksCount = $sitemap->getCount();
        if ($linksCount > 50000) {
            Yii::warning(\sprintf('Sitemap links count is %d'), $linksCount);
        }

        return $content;
    }
}
