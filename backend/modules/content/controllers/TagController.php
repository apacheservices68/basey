<?php

namespace backend\modules\content\controllers;


use common\models\Tag;
use yii\base\Controller;
use yii\web\Response;

class TagController extends \yii\web\Controller
{
    /**
     * @param $query
     * @return array
     */
    public function actionList($query)
    {
        $models = Tag::findAllByName($query);
        $items = [];

        foreach ($models as $model) {
            $items[] = ['name' => $model->name];
        }
        // We know we can use ContentNegotiator filter
        // this way is easier to show you here :)
        z()->response->format = Response::FORMAT_JSON;

        return $items;
    }
}