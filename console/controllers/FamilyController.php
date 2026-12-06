<?php

declare(strict_types=1);

namespace console\controllers;

use console\components\family\ArticleSeeder;
use console\components\family\ImageFactory;
use console\components\family\SiteSeeder;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;

/**
 * Builds (and removes) the afamily demo site: images, terms, articles, app, menu, blocks and pages.
 *
 *   php console/yii family/seed      everything, safe to re-run
 *   php console/yii family/reset     remove everything it created
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class FamilyController extends Controller
{
    public int $perCategory = 30;
    public int $images = 36;

    public function options($actionID): array
    {
        return array_merge(parent::options($actionID), ['perCategory', 'images']);
    }

    public function actionSeed(): int
    {
        $names = (new ImageFactory())->generate(Yii::getAlias('@storage/web/source/family'), $this->images);
        $this->stdout(count($names) . " images ready\n");

        $articles = (new ArticleSeeder(rtrim((string)env('STORAGE_HOST_INFO'), '/') . '/source', $names))->seed($this->perCategory);
        $this->stdout("terms: {$articles['terms']}, new articles: {$articles['articles']}\n");

        $site = (new SiteSeeder())->seed();
        $this->stdout("blocks: {$site['blocks']}, pages: {$site['pages']}\n");

        Yii::$app->cache->flush();
        Yii::$app->fileCache->flush();
        $this->stdout('open http://' . SiteSeeder::DOMAIN . "/home.htm\n");
        return ExitCode::OK;
    }

    public function actionReset(): int
    {
        (new SiteSeeder())->reset();
        (new ArticleSeeder('', ['x']))->reset();
        Yii::$app->cache->flush();
        Yii::$app->fileCache->flush();
        $this->stdout("afamily data removed (image files are kept)\n");
        return ExitCode::OK;
    }
}
