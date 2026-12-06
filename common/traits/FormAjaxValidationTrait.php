<?php

namespace common\traits;

use Yii;
use yii\base\ExitException;
use yii\base\Model;
use yii\web\Response;
use yii\widgets\ActiveForm;

/**
 * Trait FormAjaxValidationTrait
 *
 * @version 1.0
 * @author Vinh Banh <apacheservices68@gmail.com>
 * @package common\traits
 */
trait FormAjaxValidationTrait
{

    /**
     * @param array|Model $model
     *
     * @throws ExitException
     */
    protected function performAjaxValidation($model)
    {
        if (q()->isAjax && !q()->isPjax) {
            if ($model->load(z()->request->post())) {
                z()->response->format = Response::FORMAT_JSON;
                z()->response->data = ActiveForm::validate($model);
                z()->end();
            }
        }
    }

}