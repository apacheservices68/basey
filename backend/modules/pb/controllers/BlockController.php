<?php

declare(strict_types=1);

namespace backend\modules\pb\controllers;

use backend\modules\pb\models\pb\Block;
use backend\modules\pb\models\pb\BlockRevision;
use backend\modules\pb\models\pb\DynamicPageBlock;
use backend\modules\pb\services\BlockCatalog;
use backend\modules\pb\services\BlockEditor;
use backend\modules\pb\services\LayoutCatalog;
use lib\single\ZyzHelpers;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Block library: browse, create (choose type then fill the type form), edit, revisions, duplicate, delete.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class BlockController extends Controller
{
    private const TABS = ['settings', 'revisions', 'usage'];

    public function __construct($id, $module, private readonly BlockEditor $editor = new BlockEditor(), private readonly BlockCatalog $catalog = new BlockCatalog(), $config = [])
    {
        parent::__construct($id, $module, $config);
    }

    public function behaviors(): array
    {
        return ['verbs' => ['class' => VerbFilter::class, 'actions' => ['delete' => ['post'], 'duplicate' => ['post'], 'restore' => ['post']]]];
    }

    public function beforeAction($action): bool
    {
        # 12062026 embed=1 is the quick-edit dialog of the page builder: no admin chrome.
        if (Yii::$app->request->get('embed')) {
            $this->layout = 'clean';
        }
        return parent::beforeAction($action);
    }

    public function actionIndex(?string $q = null, ?string $type = null): string
    {
        $provider = new ActiveDataProvider([
            'query' => $this->catalog->query($q, $type),
            'sort' => ['defaultOrder' => ['id' => SORT_DESC], 'attributes' => ['id' => ['asc' => ['{{%block}}.id' => SORT_ASC], 'desc' => ['{{%block}}.id' => SORT_DESC]]]],
            'pagination' => ['pageSize' => 24],
        ]);
        return $this->render('index', ['provider' => $provider, 'q' => $q, 'type' => $type, 'types' => $this->catalog->typeLabels(), 'catalog' => $this->catalog]);
    }

    # 12062026 Old route kept so existing menu links and bookmarks still work.
    public function actionAdmin(): Response
    {
        return $this->redirect(['index']);
    }

    public function actionView(int $id): Response
    {
        return $this->redirect(['update', 'id' => $id]);
    }

    public function actionCreate(?string $type = null, string $layout = ''): string|Response
    {
        if ($type === null || $type === '' || $type === '0') {
            return $this->render('choose-type', ['types' => $this->catalog->typeLabels(), 'layout' => $layout]);
        }
        $model = new Block(['type' => $type]);
        $context = $this->editor->context($model, $layout);
        $post = Yii::$app->request->post('Block');
        if (is_array($post) && $this->editor->submit($model, $context['block_model'], $post)) {
            Yii::$app->session->setFlash('success', t('backend', 'Create new Block Successfully!'));
            return $this->redirect($this->afterSave($model, true));
        }
        return $this->render('form', $context + ['model' => $model, 'layout' => $layout, 'tab' => 'settings']);
    }

    public function actionUpdate(int $id, string $tab = 'settings', string $layout = ''): string|Response
    {
        $model = $this->findModel($id);
        $tab = in_array($tab, self::TABS, true) ? $tab : 'settings';
        $context = $this->editor->context($model, $layout);
        $post = Yii::$app->request->post('Block');
        if (is_array($post) && $this->editor->submit($model, $context['block_model'], $post)) {
            Yii::$app->session->setFlash('success', t('backend', 'Update Block Successfully!'));
            return $this->redirect($this->afterSave($model, false));
        }
        return $this->render('form', $context + [
            'model' => $model, 'layout' => $layout, 'tab' => $tab,
            'revisions' => $tab === 'revisions' ? $model->getRevisions()->all() : [],
            'placements' => $tab === 'usage' ? DynamicPageBlock::find()->with('page')->where(['block_id' => $id])->all() : [],
            'layouts' => new LayoutCatalog(),
        ]);
    }

    public function actionDelete(int $id): Response
    {
        $model = $this->findModel($id);
        if ($model->delete()) {
            Yii::$app->session->setFlash('success', t('backend', 'Delete block success!'));
        } else {
            Yii::$app->session->setFlash('error', implode(' ', $model->getErrorSummary(true)));
        }
        return $this->redirect(['index']);
    }

    public function actionDuplicate(int $id): Response
    {
        $source = $this->findModel($id);
        $copy = new Block(['name' => $source->name . ' (copy)', 'type' => $source->type, 'params' => $source->params]);
        $copy->save();
        Yii::$app->session->setFlash('success', t('backend', 'Block duplicated.'));
        return $this->redirect(['update', 'id' => $copy->id]);
    }

    # 12062026 Restoring writes a new revision, so history is never rewritten.
    public function actionRestore(int $id, int $revision): Response
    {
        $block = $this->findModel($id);
        $snapshot = BlockRevision::findOne(['id' => $revision, 'block_id' => $id]) ?? throw new NotFoundHttpException();
        $block->name = $snapshot->name;
        $block->params = $snapshot->params;
        $block->save();
        Yii::$app->session->setFlash('success', t('backend', 'Restored version {v}.', ['v' => $snapshot->version]));
        return $this->redirect(['update', 'id' => $id, 'tab' => 'revisions']);
    }

    private function afterSave(Block $model, bool $created): array
    {
        $route = ['update', 'id' => $model->id];
        if (Yii::$app->request->get('embed')) {
            $route += ['embed' => 1, 'saved' => $created ? 'created' : 'updated'];
        }
        return $route;
    }

    protected function findModel(int $id): Block
    {
        return Block::findOne($id) ?? throw new NotFoundHttpException(t('backend', 'The requested page does not exist.'));
    }
}
