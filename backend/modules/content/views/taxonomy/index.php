<?php

use common\models\Taxonomy;
use common\widgets\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\modules\content\models\TaxonomySearch $searchModel
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var common\models\Taxonomy $model
 */

$this->title = Yii::t('backend', 'Taxonomies');
$this->params['breadcrumbs'][] = $this->title;
?>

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
                    'value' => fn (Taxonomy $m) => Html::a(Html::encode($m->name), ['update', 'id' => $m->id]),
                ],
                'type',
                ['attribute' => 'lang', 'options' => ['style' => 'width: 6%']],
                [
                    'label' => Yii::t('backend', 'Terms'),
                    'format' => 'raw',
                    'value' => fn (Taxonomy $m) => Html::a((string)$m->getTerms()->count(), ['/content/term/index', 'TermSearch[taxonomy_id]' => $m->id]),
                    'options' => ['style' => 'width: 7%'],
                ],
                ['class' => ActionColumn::class, 'options' => ['style' => 'width: 5%'], 'template' => '{update} {delete}'],
            ],
        ]) ?>
    </div>
    <div class="card-footer"><?= getDataProviderSummary($dataProvider) ?></div>
</div>
