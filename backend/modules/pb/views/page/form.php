<?php

declare(strict_types=1);

use backend\modules\pb\assets\PageBuilderAsset;
use backend\modules\pb\models\pb\Constant;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\Json;

/**
 * @var yii\web\View $this
 * @var backend\modules\pb\models\pb\DynamicPage $model
 * @var string $title
 * @var array $layouts id => name
 * @var array $builderConfig
 * @var array $parents
 * @var array $apps
 */
PageBuilderAsset::register($this);
$this->title = $title;
$this->params['breadcrumbs'][] = ['label' => t('backend', 'Dynamic Page'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
# 12062026 Pick "defaults" on a new page like the old form did.
if (!$model->layout) {
    $model->layout = isset($layouts['defaults']) ? 'defaults' : (string)array_key_first($layouts);
}
?>
<div class="page-form">
    <?php $form = ActiveForm::begin(['id' => 'page-form']); ?>
    <?= $form->errorSummary($model) ?>
    <?= Html::activeHiddenInput($model, 'lang') ?>
    <div class="row">
        <div class="col-lg-6">
            <?= $form->field($model, 'name')->textInput() ?>
            <?= $form->field($model, 'title')->textInput() ?>
            <?= $form->field($model, 'slug')->textInput() ?>
        </div>
        <div class="col-lg-6">
            <?= $form->field($model, 'keywords')->textInput() ?>
            <?= $form->field($model, 'description')->textarea(['rows' => 5]) ?>
        </div>
    </div>
    <div class="row">
        <div class="col-md-3"><?= $form->field($model, 'status')->dropDownList(Constant::getPageStatus()) ?></div>
        <div class="col-md-3"><?= $form->field($model, 'cache_value')->textInput(['type' => 'number'])->hint(t('backend', '-1: no cache, 0: permanent, >0: seconds')) ?></div>
        <div class="col-md-3 pt-4"><?= $form->field($model, 'allow_index')->checkbox() ?></div>
        <div class="col-md-3 pt-4"><?= $form->field($model, 'allow_follow')->checkbox() ?></div>
    </div>
    <div class="row">
        <div class="col-md-3"><?= $form->field($model, 'layout')->dropDownList($layouts) ?></div>
        <div class="col-md-3"><?= $form->field($model, 'display_type')->dropDownList([], ['data-selected' => $model->display_type]) ?></div>
        <div class="col-md-3"><?= $form->field($model, 'display_app')->dropDownList($apps) ?></div>
        <div class="col-md-3"><?= $form->field($model, 'parent')->dropDownList($parents, ['id' => 'pb-parent']) ?></div>
    </div>
    <h5 class="mt-3"><?= t('backend', 'Blocks') ?></h5>
    <div id="pb-root" class="pb-root"></div>
    <input type="hidden" name="placements" id="pb-placements" value="[]">
    <script type="application/json" id="pb-config"><?= Json::htmlEncode($builderConfig) ?></script>
    <div class="mt-3">
        <?= Html::submitButton(t('backend', 'Save'), ['class' => 'btn btn-success']) ?>
        <?= Html::a(t('backend', 'Back to list'), ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>
    <?php ActiveForm::end(); ?>
</div>
