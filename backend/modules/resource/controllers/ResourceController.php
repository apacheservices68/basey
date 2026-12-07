<?php

declare(strict_types=1);

namespace backend\modules\resource\controllers;

use backend\modules\resource\config\ResourceConfig;
use backend\modules\resource\models\Resource;
use backend\modules\resource\services\ImageCropper;
use backend\modules\resource\services\ResourceLibrary;
use backend\modules\resource\services\ResourcePresenter;
use backend\modules\resource\services\ResourceUploader;
use backend\modules\resource\services\UploadRejected;
use Yii;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UploadedFile;

/**
 * Media library: page shell plus a small JSON API used by it (list, upload, update, crop, delete).
 * Route permissions come from the backend's global RBAC filter; ownership is checked here for edits.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class ResourceController extends Controller
{
    private ResourceUploader $uploader;
    private ResourcePresenter $presenter;
    private ResourceLibrary $library;

    # 12072026 Built in init(), not injected: Yii's container cannot resolve the storage interface the services default to.
    public function init(): void
    {
        parent::init();
        $this->uploader = new ResourceUploader();
        $this->presenter = new ResourcePresenter();
        $this->library = new ResourceLibrary($this->presenter);
    }

    public function behaviors(): array
    {
        # 12072026 Every write is POST-only (CSRF-checked by Yii); delete used to be a GET.
        return ['verbs' => ['class' => VerbFilter::class, 'actions' => [
            'upload' => ['post'], 'update' => ['post'], 'crop' => ['post'], 'delete' => ['post'],
        ]]];
    }

    public function actionIndex(): string
    {
        $request = Yii::$app->request;
        $embed = (bool)$request->get('embed');
        $embed && $this->layout = '@backend/views/layouts/resource';
        return $this->render('index', [
            'embed' => $embed,
            'type' => (string)$request->get('type', 'all'),
            'limits' => ResourceConfig::limits(),
            'extensions' => ResourceConfig::extensions(),
            'sizes' => ResourceConfig::SIZES,
        ]);
    }

    public function actionList(): Response
    {
        return $this->asJson($this->library->search(Yii::$app->request->get(), (int)Yii::$app->user->id));
    }

    public function actionUpload(): Response
    {
        $file = UploadedFile::getInstanceByName('file');
        if ($file === null) {
            return $this->fail('Không nhận được file (có thể vượt giới hạn dung lượng của máy chủ).', 400);
        }
        try {
            [$resource, $duplicate] = $this->uploader->upload($file);
        } catch (UploadRejected $e) {
            return $this->fail($e->getMessage(), 422);
        }
        return $this->asJson(['ok' => true, 'duplicate' => $duplicate, 'item' => $this->presenter->item($resource)]);
    }

    public function actionUpdate(int $id): Response
    {
        $model = $this->editable($id);
        $post = Yii::$app->request->post();
        $model->name = (string)($post['title'] ?? $model->name);
        $model->alt = (string)($post['alt'] ?? $model->alt);
        $model->body = (string)($post['description'] ?? $model->body);
        if (!$model->save()) {
            return $this->fail(implode('; ', $model->getFirstErrors()), 422);
        }
        return $this->asJson(['ok' => true, 'item' => $this->presenter->item($model)]);
    }

    public function actionCrop(int $id): Response
    {
        $source = $this->find($id);
        $post = Yii::$app->request->post();
        try {
            $copy = (new ImageCropper())->crop($source, [
                'x' => (float)($post['x'] ?? 0), 'y' => (float)($post['y'] ?? 0),
                'width' => (float)($post['width'] ?? 0), 'height' => (float)($post['height'] ?? 0),
                'rotate' => (int)($post['rotate'] ?? 0),
            ]);
        } catch (UploadRejected $e) {
            return $this->fail($e->getMessage(), 422);
        }
        return $this->asJson(['ok' => true, 'item' => $this->presenter->item($copy)]);
    }

    public function actionDelete(int $id): Response
    {
        $this->editable($id)->delete();
        return $this->asJson(['ok' => true]);
    }

    private function fail(string $message, int $status): Response
    {
        Yii::$app->response->statusCode = $status;
        return $this->asJson(['ok' => false, 'error' => $message]);
    }

    private function find(int $id): Resource
    {
        return Resource::find()->visible()->where(['id' => $id])->one() ?? throw new NotFoundHttpException('Resource not found.');
    }

    # 12072026 Only the uploader or an administrator may change or delete a file.
    private function editable(int $id): Resource
    {
        $model = $this->find($id);
        $this->presenter->canEdit($model) || throw new ForbiddenHttpException('Bạn không có quyền sửa/xóa file này.');
        return $model;
    }
}
