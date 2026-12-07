<?php

declare(strict_types=1);

namespace api\modules\v2;

use yii\filters\ContentNegotiator;
use yii\filters\VerbFilter;
use yii\web\Response;

# 12072026 No CORS filter on purpose: browsers never call this API, only the Next.js server does (see CLAUDE.md).
/**
 * Public, read-only content API for frontends (Next.js and others). Everything it returns comes from the Redis read
 * model, which only the feed worker writes. v1 (REST over MySQL) is untouched.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
final class Module extends \yii\base\Module
{
    public $controllerNamespace = 'api\modules\v2\controllers';

    public function behaviors(): array
    {
        return [
            'contentNegotiator' => ['class' => ContentNegotiator::class, 'formats' => ['application/json' => Response::FORMAT_JSON]],
            'verbs' => ['class' => VerbFilter::class, 'actions' => ['*' => ['GET', 'HEAD', 'OPTIONS']]],
        ];
    }
}
