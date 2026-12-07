<?php

declare(strict_types=1);

namespace common\components\error;

use common\components\app\AppRegistry;
use common\components\feed\StaticMirror;
use Throwable;
use Yii;
use yii\web\ErrorHandler;
use yii\web\HttpException;

/**
 * Web error handler driven by Key-Value Storage `frontend.debug`.
 *
 * # 12062026 Key = 1: debug on, the full exception page (trace) is shown and the 404 page is off.
 * # 12062026 Key = 0 or missing: any error, including a down Redis/S3/Elasticsearch provider, answers with the 404 page.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class SwitchableErrorHandler extends ErrorHandler
{
    public const KEY = 'frontend.debug';

    # 12062026 Standalone view: it must render even when every data provider is down, so it touches no layout or data.
    public string $notFoundView = '@common/components/error/views/404.php';

    protected function renderException($exception): void
    {
        if ($this->debugEnabled()) {
            $this->renderDebug($exception);
            return;
        }
        $this->renderNotFound($exception);
    }

    # 12062026 No MySQL, no Redis here: the flag is a file the feed worker keeps in sync with the key.
    private function debugEnabled(): bool
    {
        return StaticMirror::debugOn();
    }

    private function renderDebug(Throwable $exception): void
    {
        # 12062026 Same output as Yii's debug mode, forced on regardless of YII_DEBUG.
        $response = $this->prepareResponse($exception);
        $response->data = $this->renderFile($this->exceptionView, ['exception' => $exception]);
        $response->send();
    }

    private function renderNotFound(Throwable $exception): void
    {
        # 12062026 The real cause goes to the PHP error log, not the DB log target: a 404 must touch no data store.
        if (!$exception instanceof HttpException) {
            error_log((string)$exception);
        }
        $response = $this->prepareResponse($exception);
        $response->setStatusCode(404);
        $response->format = \yii\web\Response::FORMAT_HTML;
        $response->data = $this->notFoundHtml();
        $response->send();
    }

    # 12072026 The 404 page of this domain's app ("{app}-404-page" in the page builder) wins; the built-in view is only the
    # fallback for apps that have none. Reading the host's app uses the domain map file/.env, never MySQL or Redis.
    private function notFoundHtml(): string
    {
        try {
            $app = AppRegistry::slugFor(Yii::$app->request->hostInfo);
            $html = $app === null ? null : StaticMirror::read(StaticMirror::notFoundFile($app));
        } catch (Throwable) {
            $html = null;
        }
        return $html ?? $this->renderFile(Yii::getAlias($this->notFoundView), []);
    }

    private function prepareResponse(Throwable $exception): \yii\web\Response
    {
        $response = Yii::$app->has('response') ? Yii::$app->getResponse() : new \yii\web\Response();
        $response->isSent = false;
        $response->stream = null;
        $response->data = null;
        $response->content = null;
        $response->format = \yii\web\Response::FORMAT_HTML;
        $response->setStatusCode($exception instanceof HttpException ? $exception->statusCode : 500);
        return $response;
    }
}
