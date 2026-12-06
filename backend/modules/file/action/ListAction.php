<?php
namespace backend\modules\file\action;

use api\modules\v1\resources\Article;
use backend\modules\file\models\search\FileStorageItemSearch;
use common\models\FileStorageItem;
use Yii;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\rest\Action;

/**
 * Class ListAction
 *
 * @author Vinh Banh <apacheservices68@gmail.com>
 * @package backend\modudes\file\action
 * @version 1.0
 */
class ListAction extends \yii\base\Action
{
    public function run()
    {
        $searchModel = new FileStorageItemSearch();
        $dataProvider = $searchModel->search(q()->queryParams);
        $dataProvider->sort = [
            'defaultOrder' => ['created_at' => SORT_DESC],
        ];
        $components = ArrayHelper::map(
            FileStorageItem::find()->select('component')->distinct()->all(),
            'component',
            'component'
        );
        $result = new ActiveDataProvider(array(
            'query' => $dataProvider
        ));
        var_dump($result);die;
    }

}