<?php

declare(strict_types=1);

namespace api\modules\v2\components;

use yii\base\ActionFilter;
use yii\helpers\Json;

/**
 * Public read endpoints: ETag from the JSON body, short shared cache, 304 when the client already has it.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class ConditionalGet extends ActionFilter
{
    public int $maxAge = 5;
    public int $staleWhileRevalidate = 60;

    public function afterAction($action, $result)
    {
        $response = \Yii::$app->response;
        $response->format = \yii\web\Response::FORMAT_JSON;
        if ($response->statusCode !== 200) {
            return $result;
        }
        $etag = '"' . md5(Json::encode($result)) . '"';
        $response->headers->set('ETag', $etag);
        $response->headers->set('Cache-Control', "public, max-age={$this->maxAge}, stale-while-revalidate={$this->staleWhileRevalidate}");
        if (trim((string)\Yii::$app->request->headers->get('If-None-Match')) === $etag) {
            $response->statusCode = 304;
            return null;
        }
        return $result;
    }
}
