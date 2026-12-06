<?php

/**
 * @var yii\web\View $this
 * @var common\models\Taxonomy $model
 */

$this->title = Yii::t('backend', 'Update taxonomy') . ': ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Taxonomies'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Update');
?>

<?= $this->render('_form', ['model' => $model]) ?>
