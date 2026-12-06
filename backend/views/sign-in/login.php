<?php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

/* @var $this yii\web\View */
/* @var $form yii\bootstrap5\ActiveForm */
/* @var $model \backend\models\LoginForm */

$this->title = Yii::t('backend', 'Sign In');
$this->params['breadcrumbs'][] = $this->title;
# 12062026 AdminLTE 4 login page body classes.
$this->params['body-class'] = 'login-page bg-body-secondary';
?>
<div class="login-box">
    <div class="card card-outline card-primary">
        <div class="card-header text-center">
            <h1 class="mb-0"><?php echo Html::encode(Yii::$app->name) ?></h1>
        </div>
        <div class="card-body login-card-body">
            <p class="login-box-msg"><?php echo Yii::t('backend', 'Sign in to start your session') ?></p>

            <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>
            <?php echo $form->errorSummary($model) ?>
            <?php echo $form->field($model, 'username', [
                'inputTemplate' => '<div class="input-group">
                    {input}
                    <div class="input-group-text"><span class="fas fa-user"></span></div>
                </div>',
            ]) ?>
            <?php echo $form->field($model, 'password', [
                'inputTemplate' => '<div class="input-group">
                    {input}
                    <div class="input-group-text"><span class="fas fa-lock"></span></div>
                </div>',
            ])->passwordInput() ?>
            <?php echo $form->field($model, 'rememberMe')->checkbox() ?>

            <?php echo Html::submitButton(Yii::t('backend', 'Sign In'). ' <span class="fas fa-arrow-right fa-sm"></span>', [
                'class' => 'btn btn-primary w-100',
                'name' => 'login-button'
            ]) ?>
            <?php ActiveForm::end() ?>
        </div>
    </div>
</div>