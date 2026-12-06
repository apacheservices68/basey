<?php

declare(strict_types=1);

namespace backend\modules\pb\controllers;

use backend\modules\pb\models\pb\Constant;
use backend\modules\pb\models\pb\DynamicPage;
use backend\modules\pb\models\pb\DynamicPageBlock;
use backend\modules\pb\models\pb\DynamicPageSearch;
use backend\modules\pb\services\BlockCatalog;
use backend\modules\pb\services\LayoutCatalog;
use backend\modules\pb\services\PagePlacementService;
use InvalidArgumentException;
use lib\single\ZyzHelpers;
use Yii;
use yii\db\Query;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Pages of the page builder: list, edit SEO fields and place blocks into layout regions.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class PageController extends Controller
{
    public function __construct($id, $module, private readonly PagePlacementService $placements = new PagePlacementService(), $config = [])
    {
        parent::__construct($id, $module, $config);
    }

    public function behaviors(): array
    {
        return ['verbs' => ['class' => VerbFilter::class, 'actions' => ['delete' => ['post']]]];
    }

    public function actionIndex(): string
    {
        $search = new DynamicPageSearch();
        $provider = $search->search(Yii::$app->request->queryParams);
        $ids = array_column($provider->getModels(), 'id');
        return $this->render('index', [
            'searchModel' => $search,
            'dataProvider' => $provider,
            'blockCounts' => $this->blockCounts($ids),
            'layouts' => (new LayoutCatalog())->names(),
        ]);
    }

    public function actionCreate(): string|Response
    {
        $model = new DynamicPage(['status' => Constant::PAGE_ACTIVE, 'parent' => 0, 'cache_value' => -1, 'allow_index' => 1, 'allow_follow' => 1, 'lang' => ZyzHelpers::mainLanguage()]);
        return $this->persist($model, []) ?: $this->renderForm($model, [], t('backend', 'Create Dynamic Page'));
    }

    public function actionUpdate(int $id): string|Response
    {
        $model = $this->findModel($id);
        $current = $this->placementRows($id);
        return $this->persist($model, $current) ?: $this->renderForm($model, $current, t('backend', 'Update Dynamic Page'));
    }

    public function actionDelete(int $id): Response
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', t('backend', 'Delete page success!'));
        return $this->redirect(['index']);
    }

    # 12062026 Used by "Copy blocks from page": returns the placements of another page.
    public function actionPlacements(int $id): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $page = $this->findModel($id);
        return ['layout' => $page->layout, 'placements' => $this->placementRows($id)];
    }

    # 12062026 Returns true after a successful POST (redirect), false when the form must be shown again.
    private function persist(DynamicPage $model, array $current): Response|false
    {
        $request = Yii::$app->request;
        if (!$request->isPost || !$model->load($request->post())) {
            return false;
        }
        try {
            $rows = $this->placements->parse($request->post('placements'));
        } catch (InvalidArgumentException $e) {
            $model->addError('layout', $e->getMessage());
            return false;
        }
        try {
            if (!$this->placements->save($model, $rows)) {
                return false;
            }
        } catch (InvalidArgumentException $e) {
            # 12062026 A tampered request (unknown block id) is shown as a form error, not a 500.
            $model->addError('layout', $e->getMessage());
            return false;
        }
        Yii::$app->session->setFlash('success', t('backend', 'Save page successfully!'));
        return $this->redirect(['update', 'id' => $model->id]);
    }

    private function renderForm(DynamicPage $model, array $current, string $title): string
    {
        $layouts = new LayoutCatalog();
        $posted = Yii::$app->request->isPost ? $this->safeRows(Yii::$app->request->post('placements')) : $current;
        return $this->render('form', [
            'model' => $model,
            'title' => $title,
            'layouts' => $layouts->names(),
            'builderConfig' => [
                'layouts' => $layouts->clientConfig(),
                'library' => (new BlockCatalog())->libraryItems(),
                'placements' => $posted,
                'urls' => [
                    'placements' => Yii::$app->urlManager->createUrl(['/pb/page/placements']),
                    'newBlock' => Yii::$app->urlManager->createUrl(['/pb/block/create', 'embed' => 1]),
                    'editBlock' => Yii::$app->urlManager->createUrl(['/pb/block/update', 'embed' => 1]),
                ],
                'i18n' => $this->i18n(),
            ],
            'parents' => $this->parentOptions($model),
            'apps' => $this->appOptions(),
        ]);
    }

    private function safeRows(?string $json): array
    {
        try {
            return $this->placements->parse($json);
        } catch (InvalidArgumentException) {
            return [];
        }
    }

    private function placementRows(int $pageId): array
    {
        return array_map(
            static fn(array $row): array => ['region' => (int)$row['region'], 'block_id' => (int)$row['block_id'], 'status' => (int)$row['status']],
            DynamicPageBlock::find()->where(['page_id' => $pageId])->orderBy(['region' => SORT_ASC, 'block_order' => SORT_ASC])->asArray()->all()
        );
    }

    private function blockCounts(array $pageIds): array
    {
        if ($pageIds === []) {
            return [];
        }
        return (new Query())->select(['n' => 'COUNT(*)', 'page_id'])->from('{{%dynamic_page_block}}')
            ->where(['page_id' => $pageIds])->groupBy('page_id')->indexBy('page_id')->column();
    }

    private function parentOptions(DynamicPage $model): array
    {
        $query = DynamicPage::find()->select(['name', 'id'])->where(['status' => Constant::PAGE_ACTIVE])->orderBy('name');
        if (!$model->isNewRecord) {
            $query->andWhere(['<>', 'id', $model->id]);
        }
        return [0 => t('backend', 'None')] + $query->indexBy('id')->column();
    }

    private function appOptions(): array
    {
        $apps = ['all' => t('backend', 'All')];
        foreach ((array)ZyzHelpers::getAllApps() as $app) {
            $apps[$app] = ucfirst((string)$app);
        }
        return $apps;
    }

    private function i18n(): array
    {
        return [
            'library' => t('backend', 'Block library'), 'search' => t('backend', 'Search blocks…'), 'allTypes' => t('backend', 'All types'),
            'newBlock' => t('backend', 'New block'), 'addTo' => t('backend', 'Add to region'), 'add' => t('backend', 'Add'),
            'remove' => t('backend', 'Remove'), 'edit' => t('backend', 'Edit'), 'up' => t('backend', 'Move up'), 'down' => t('backend', 'Move down'),
            'enabled' => t('backend', 'Enabled'), 'disabled' => t('backend', 'Disabled'), 'emptyRegion' => t('backend', 'Drop blocks here'),
            'emptyLibrary' => t('backend', 'No block matches.'), 'unassigned' => t('backend', 'Not in this layout (move them or they will be dropped)'),
            'usedOn' => t('backend', 'pages'), 'copyFromParent' => t('backend', 'Copy blocks from parent page'),
            'confirmCopy' => t('backend', 'Replace the blocks of this page with the ones from the selected page?'),
            'confirmDrop' => t('backend', 'Some blocks are in regions that do not exist in this layout and will be dropped. Save anyway?'),
            'noParent' => t('backend', 'Select a parent page first.'), 'close' => t('backend', 'Close'), 'missing' => t('backend', 'Unknown block'),
        ];
    }

    protected function findModel(int $id): DynamicPage
    {
        return DynamicPage::findOne($id) ?? throw new NotFoundHttpException(t('backend', 'The requested page does not exist.'));
    }
}
