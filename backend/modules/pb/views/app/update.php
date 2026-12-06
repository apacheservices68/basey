<?php

/**
 * @var yii\web\View $this
 * @var common\models\App $model
 */

$this->title = Yii::t('backend', 'Update app') . ': ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Apps (domains)'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>

<?= $this->render('_form', ['model' => $model]) ?>
