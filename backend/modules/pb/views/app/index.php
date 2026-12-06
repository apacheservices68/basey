<?php

use common\grid\EnumColumn;
use common\models\App;
use common\widgets\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\modules\pb\models\pb\AppSearch $searchModel
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var common\models\App $model
 */

$this->title = Yii::t('backend', 'Apps (domains)');
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="alert alert-info">
    <?= Yii::t('backend', 'Rows here override APP_CONFIG_DEFAULT in .env. Without a matching active row the .env value is used.') ?>
</div>

<?= $this->render('_form', ['model' => $model]) ?>

<div class="card">
    <div class="card-body p-0">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'layout' => "{items}\n{pager}",
            'options' => ['class' => ['gridview', 'table-responsive']],
            'tableOptions' => ['class' => ['table', 'text-nowrap', 'table-striped', 'table-bordered', 'mb-0']],
            'columns' => [
                ['attribute' => 'id', 'options' => ['style' => 'width: 5%']],
                [
                    'attribute' => 'name',
                    'format' => 'raw',
                    'value' => fn (App $m) => Html::a(Html::encode($m->name), ['update', 'id' => $m->id]),
                ],
                'slug',
                [
                    'attribute' => 'domain',
                    'format' => 'raw',
                    'value' => fn (App $m) => $m->domain ? Html::encode($m->domain) : '<span class="text-muted">—</span>',
                ],
                [
                    'label' => Yii::t('backend', 'Pages'),
                    'value' => fn (App $m) => $m->countPages(),
                    'options' => ['style' => 'width: 7%'],
                ],
                [
                    'class' => EnumColumn::class,
                    'attribute' => 'status',
                    'enum' => App::statuses(),
                    'filter' => App::statuses(),
                    'options' => ['style' => 'width: 10%'],
                ],
                ['class' => ActionColumn::class, 'options' => ['style' => 'width: 5%'], 'template' => '{update} {delete}'],
            ],
        ]) ?>
    </div>
    <div class="card-footer"><?= getDataProviderSummary($dataProvider) ?></div>
</div>
