<?php

declare(strict_types=1);

namespace api\modules\v2\controllers;

use common\components\pageblock\PagePayload;

/**
 * GET /v2/page?host=<host>&slug=<slug>  ->  page record + blocks by region (params decoded).
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class PageController extends ReadController
{
    public function actionView(string $slug = 'home'): array
    {
        $app = $this->appSlug();
        $payload = (new PagePayload($this->reader()))->build($app, $slug);
        return ['app' => $app] + ($payload ?? $this->notFound('Page'));
    }
}
