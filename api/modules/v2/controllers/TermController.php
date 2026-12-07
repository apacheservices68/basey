<?php

declare(strict_types=1);

namespace api\modules\v2\controllers;

/**
 * GET /v2/term?id=<id>  or  /v2/term?taxonomy=<id>&slug=<slug>  ->  one term.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class TermController extends ReadController
{
    public function actionView(): array
    {
        $get = \Yii::$app->request->get();
        $reader = $this->reader();
        $term = isset($get['id']) ? $reader->term((int)$get['id']) : $reader->termBySlug((int)($get['taxonomy'] ?? 0), (string)($get['slug'] ?? ''));
        return $term ?? $this->notFound('Term');
    }
}
