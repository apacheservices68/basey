<?php


namespace api\modules\v1\controllers;


use api\modules\v1\resources\Article;
use api\modules\v1\resources\FileStorage;
use common\models\FileStorageItem;
use yii\data\ActiveDataProvider;
use yii\db\ActiveRecord;
use yii\rest\ActiveController;
use yii\rest\IndexAction;
use yii\rest\OptionsAction;
use yii\rest\ViewAction;
use yii\web\HttpException;

/**
 * @SWG\Swagger(
 *     schemes={"http","https"},
 *     basePath="/",
 *     @SWG\Info(
 *         version="2.0.0",
 *         title="Zyz 2.0 API Documentation",
 *         description="API description...",
 *         termsOfService="",
 *         @SWG\License(
 *             name="BSD License",
 *             url="https://raw.githubusercontent.com/yii2-starter-kit/yii2-starter-kit/master/LICENSE.md"
 *         )
 *     ),
 * )
 * @author Vinh Banh <apacheservices68@gmail.com>
 */

class FileStorageController extends ActiveController
{
    /**
     * @var string
     */
    public $modelClass = FileStorage::class;


    /**
     * @return array
     */
    public function actions()
    {
        return [
            'index' => [
                'class' => IndexAction::class,
                'modelClass' => $this->modelClass,
                'prepareDataProvider' => [$this, 'prepareDataProvider']
            ],
            'view' => [
                'class' => ViewAction::class,
                'modelClass' => $this->modelClass,
                'findModel' => [$this, 'findModel']
            ],
            'options' => [
                'class' => OptionsAction::class,
            ]
        ];
    }

    /**
     * @return ActiveDataProvider
     */
    public function prepareDataProvider()
    {
        return new ActiveDataProvider(array(
            'query' => FileStorage::find()
        ));
    }

    public function prepareDataFiltered(){

    }

    /**
     * @param $id
     * @return array|null|ActiveRecord
     * @throws HttpException
     */
    public function findModel($id)
    {
        $model = FileStorageItem::find()
            ->where(['id' => (int)$id])
            ->one();
        if (!$model) {
            throw new HttpException(404);
        }
        return $model;
    }
}