<?php

use common\models\App;
use rmrevin\yii\fontawesome\FAS;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var common\models\App $model
 */
?>

<?php $form = ActiveForm::begin(['enableClientValidation' => false, 'enableAjaxValidation' => true]) ?>
<div class="card card-success">
    <div class="card-header">
        <h3 class="card-title">
            <?= $model->isNewRecord ? Yii::t('backend', 'Create a new app') : Yii::t('backend', 'Update app') ?>
        </h3>
    </div>
    <div class="card-body">
        <?= $form->errorSummary($model) ?>
        <div class="row">
            <div class="col-md-4"><?= $form->field($model, 'name')->textInput(['maxlength' => 200]) ?></div>
            <div class="col-md-4">
                <?= $form->field($model, 'slug')->textInput(['maxlength' => 255])
                    ->hint(Yii::t('backend', 'Prefix of page slugs, e.g. "news" gives "news-home". Letters, digits and "_" only.')) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'domain')->textInput(['maxlength' => 255, 'placeholder' => 'news.example.com'])
                    ->hint(Yii::t('backend', 'Host only. http/https, port and case are normalized; matches both schemes.')) ?>
            </div>
        </div>
        <?= $form->field($model, 'description')->textInput() ?>
        <?= $form->field($model, 'status')->checkbox(['label' => Yii::t('backend', 'Active (unchecked falls back to .env)')]) ?>
    </div>
    <div class="card-footer">
        <?= Html::submitButton(
            FAS::icon('save') . ' ' . ($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Save Changes')),
            ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
        ) ?>
    </div>
</div>
<?php ActiveForm::end() ?>
