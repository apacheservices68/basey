<?php
/**
 * @author Banh Vinh <apacheservices68@gmail.com>
 * @var $this  yii\web\View
 * @var $model common\models\Page
 */

# 12062026 The view was missing, so opening /content/page/create directly (or a failed inline save) returned HTTP 500.
$this->title = Yii::t('backend', 'Create {modelClass}', ['modelClass' => 'Page']);

$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Pages'), 'url' => ['index']];
$this->params['breadcrumbs'][] = Yii::t('backend', 'Create');

echo $this->render('_form', ['model' => $model]);
