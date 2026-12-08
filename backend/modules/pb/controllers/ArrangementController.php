<?php

declare(strict_types=1);

namespace backend\modules\pb\controllers;

use backend\modules\pb\models\pb\DynamicPage;
use backend\modules\pb\services\ArrangementBoard;
use common\components\arrangement\ArrangementRepository;
use Yii;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * "Xếp trang": hand-pick the articles shown by the blocks of a page.
 *
 * @author Banh Vinh <apacheservices68@gmail.com>
 */
class ArrangementController extends Controller
{
    public function behaviors(): array
    {
        return ['verbs' => ['class' => VerbFilter::class, 'actions' => ['save' => ['post']]]];
    }

    public function actionIndex(): string
    {
        return $this->render('index', ['layouts' => (new ArrangementBoard())->layouts()]);
    }

    public function actionPage(int $id): Response
    {
        return $this->asJson((new ArrangementBoard())->page($this->find($id)));
    }

    public function actionArticles(int $taxonomy, int $term = 0, string $q = '', int $offset = 0): Response
    {
        return $this->asJson((new ArrangementBoard())->articles($taxonomy, $term, $q, $offset));
    }

    # 12082026 "Lưu & xuất bản": the whole page state is sent, blocks left out are locked again.
    public function actionSave(): Response
    {
        $page = $this->find((int)Yii::$app->request->post('page'));
        $blocks = json_decode((string)Yii::$app->request->post('blocks'), true);
        $board = new ArrangementBoard();
        try {
            if (!is_array($blocks)) {
                throw new \InvalidArgumentException('Dữ liệu gửi lên không hợp lệ.');
            }
            $slots = array_map(static fn (array $b) => $b['slots'], $board->blocks($page));
            (new ArrangementRepository())->save((int)$page->id, $blocks, $slots, (int)Yii::$app->user->id);
        } catch (\InvalidArgumentException $e) {
            Yii::$app->response->statusCode = 422;
            return $this->asJson(['error' => $e->getMessage()]);
        }
        return $this->asJson(['saved' => true]);
    }

    private function find(int $id): DynamicPage
    {
        return DynamicPage::findOne($id) ?? throw new NotFoundHttpException('Page không tồn tại.');
    }
}
