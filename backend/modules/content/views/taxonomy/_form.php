<?php

use rmrevin\yii\fontawesome\FAS;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var common\models\Taxonomy $model
 */
?>

<?php $form = ActiveForm::begin(['enableClientValidation' => false, 'enableAjaxValidation' => true]) ?>
<div class="card card-success">
    <div class="card-header">
        <h3 class="card-title"><?= $model->isNewRecord ? Yii::t('backend', 'Create a new taxonomy') : Yii::t('backend', 'Update taxonomy') ?></h3>
    </div>
    <div class="card-body">
        <?= $form->errorSummary($model) ?>
        <div class="row">
            <div class="col-md-5"><?= $form->field($model, 'name')->textInput(['maxlength' => 255]) ?></div>
            <div class="col-md-5"><?= $form->field($model, 'type')->textInput(['maxlength' => 255])->hint(Yii::t('backend', 'e.g. category')) ?></div>
            <div class="col-md-2"><?= $form->field($model, 'lang')->input('number') ?></div>
        </div>
        <?= $form->field($model, 'description')->textarea(['rows' => 2]) ?>
    </div>
    <div class="card-footer">
        <?= Html::submitButton(
            FAS::icon('save') . ' ' . ($model->isNewRecord ? Yii::t('backend', 'Create') : Yii::t('backend', 'Save Changes')),
            ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']
        ) ?>
    </div>
</div>
<?php ActiveForm::end() ?>
