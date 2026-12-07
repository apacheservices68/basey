<?php

declare(strict_types=1);

namespace api\modules\v2\controllers;

/**
 * GET /v2/menu/<key>  ->  menu items.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class MenuController extends ReadController
{
    public function actionView(string $key): array
    {
        return ['key' => $key, 'items' => $this->reader()->menu($key) ?? $this->notFound('Menu')];
    }
}
