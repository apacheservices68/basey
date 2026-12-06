<?php
namespace backend\modules\resource\components;

use backend\modules\resource\models\Resource;
use backend\modules\resource\models\ResourceSearch;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;

class ResourceWidget extends \yii\base\Widget
{
    /**
     * @var mixed
     */
    private $visible = true;
    /**
     * @var array|mixed|null
     */
    private $layout;

    const PLAYER_APP = 'ttnew';
    const PLAYER_SITE_PATH = '//player.tuoitrenews.vn';

    /**
     * @param string $value
     * @return mixed
     */
    public function __get($value)
    {
        return $this->$value;
    }

    /**
     * @param string $name
     * @param mixed $value
     */
    public function __set($name, $value)
    {
        $this->$name = $value;
    }

    public function init()
    {
    }

    /**
     * @return string|void
     */
    public function run()
    {
        if ($this->visible) {
            $this->renderContent();
        }
    }


    /**
     */
    protected function renderContent()
    {
        $pageSize = 4 * 8;
        $layout = q()->get('layout', false);
        $layout_path = '@backend/views/layouts/';

        if ($layout !== false && $layout != '') {
            z()->controller->layout = $layout_path.$layout;
            $pageSize = 4 * 7;
        }
        $model = new ResourceSearch();
        $model->setAttributes(['name'=>'', 'body'=>'', 'path'=>'', 'type'=>'', 'created_at'=>null, 'updated_at'=>null, 'creator'=>null, 'where'=>'']);
        $mode = q()->get('mode', 'list');
        $keywords = q()->get('q', '');
        $type = q()->get('type', 'all');
        $date_from = q()->get('date_from', '');
        $date_to = q()->get('date_to', '');
        $uploadBy = q()->get('by', 'anyone');
        $pathKeywords = q()->get('q1', '');
//        $taxonomy = q()->get('taxonomy', '1');
        $embed = q()->get('embed', false);

        $searchParams['mode'] = $mode;
        $searchParams['keywords'] = $keywords;
        $searchParams['pathKeywords'] = $pathKeywords;
        $searchParams['type'] = $type;
        $searchParams['by'] = $uploadBy;

        $searchModel = new ResourceSearch();
        $dataProvider = $searchModel->search(q()->queryParams);

        if ($keywords !== '') {
            $dataProvider->query->andFilterWhere(['like', 'name', $keywords]);
        }

        if ($pathKeywords !== '') {
            $dataProvider->query->andWhere(['like', 'path', $pathKeywords]);
        }

        if ($type !== 'all') {
            $types = ['image', 'video', 'audio'];
            if (in_array($type, $types)) {
                $dataProvider->query->andFilterWhere(['like', 'type', $type]);
            } else {
                $dataProvider->query->andWhere(['not in', 'type', $types]);
            }
        } else if ($embed){
            $dataProvider->query->andFilterWhere([
                'or',
                ['not like', 'type', 'video'],
                [
                    'and',
                    ['like', 'type', 'video'],
                    ['<=', 'created_at', strtotime("-05 minutes")]
                ]
            ]);
        }

        if ($date_from !== "" && $date_to !== "") {
            $from = str_replace('/', '-', $date_from);
            $to = str_replace('/', '-', $date_to);
            $dataProvider->query->andWhere(['between', 'created_at', strtotime($from), strtotime($to)]);
        }elseif ($date_from === "" && $date_to !== "") {
            $to = str_replace('/', '-', $date_to);
            $dataProvider->query->andWhere(['<', 'created_at', strtotime($to)]);
        }elseif ($date_from !== "" && $date_to === "") {
            $from = str_replace('/', '-', $date_from);
            $dataProvider->query->andWhere(['>=', 'created_at', strtotime($from)]);
        } elseif ($type == 'video' && $embed){
            $dataProvider->query->andWhere(['<', 'created_at', strtotime("-05 minutes")]);
        }

        if ($uploadBy == 'me') {
            $dataProvider->query->andWhere(['creator' => user()->id]);
        }

//        $dataProvider->query->andWhere(['taxonomy' => $taxonomy]);
        $dataProvider->sort->defaultOrder = ['id'=>SORT_DESC];

        $dataProvider->pagination->pageSize = $pageSize;

        echo $this->render('index', [
            'mode' => $mode,
            'layout' => $layout,
            'searchModel' => $searchModel,
            'searchParams' => $searchParams,
            'dataProvider' => $dataProvider,
        ]);
    }

}