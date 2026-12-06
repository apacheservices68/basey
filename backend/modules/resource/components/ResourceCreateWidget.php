<?php
namespace backend\modules\resource\components;

use backend\modules\resource\models\Resource;
use backend\modules\resource\models\ResourceSearch;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;

class ResourceCreateWidget extends \yii\base\Widget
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
        $model = new Resource();
        $model->creator = z()->user->id;

        if ($model->load(q()->post()) && $model->save()) {
            return z()->controller->redirect(['view', 'id' => $model->id]);
        }

        $layout = q()->get('layout', false);
        $layout_path = '@backend/views/layouts/';
        $embed = 1;

        if ($layout !== false && $layout != '') {
            z()->controller->layout = $layout_path.$layout;
        }

        echo $this->render('create', [
            'model' => $model,
            'layout' => $layout,
            'mode' => $embed
        ]);
    }

}