<?php

declare(strict_types=1);

namespace api\modules\v2\controllers;

use api\modules\v2\components\ConditionalGet;
use common\components\app\AppRegistry;
use common\components\feed\FeedReader;
use yii\rest\Controller;
use yii\web\NotFoundHttpException;

/**
 * Base of the v2 read endpoints.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
abstract class ReadController extends Controller
{
    public function behaviors(): array
    {
        return ['conditionalGet' => ConditionalGet::class];
    }

    protected function reader(): FeedReader
    {
        return FeedReader::app();
    }

    # 12072026 A site is found by the host of its public domain; `app` (the app slug) is accepted for local development.
    protected function appSlug(): string
    {
        $request = \Yii::$app->request;
        $slug = (string)$request->get('app', '') ?: AppRegistry::slugFor((string)$request->get('host', ''));
        $slug !== null && $slug !== '' || throw new NotFoundHttpException('Unknown site.');
        return $slug;
    }

    protected function notFound(string $what): never
    {
        throw new NotFoundHttpException("$what not found.");
    }
}
