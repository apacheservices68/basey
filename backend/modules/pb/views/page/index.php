<?php

declare(strict_types=1);

use backend\modules\pb\models\pb\Constant;
use yii\bootstrap5\Html;
use yii\grid\GridView;

/**
 * @var yii\web\View $this
 * @var backend\modules\pb\models\pb\DynamicPageSearch $searchModel
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var array $blockCounts
 * @var array $layouts
 */
$this->title = t('backend', 'Dynamic Page');
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="page-index">
    <p><?= Html::a(t('backend', 'Create Dynamic Page'), ['create'], ['class' => 'btn btn-success']) ?>
        <?= Html::a(t('backend', 'Block library'), ['block/index'], ['class' => 'btn btn-outline-secondary']) ?></p>
    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'options' => ['class' => 'grid-view table-responsive'],
        'tableOptions' => ['class' => 'table table-striped table-bordered'],
        'columns' => [
            'id',
            [
                'attribute' => 'name',
                'format' => 'raw',
                'value' => static fn($m): string => Html::a(Html::encode($m->name), ['update', 'id' => $m->id]) . '<br><small class="text-muted">' . Html::encode($m->title) . '</small>',
            ],
            'slug',
            ['attribute' => 'layout', 'filter' => $layouts, 'value' => static fn($m): string => $layouts[$m->layout] ?? $m->layout],
            [
                'label' => t('backend', 'Blocks'),
                'contentOptions' => ['class' => 'text-center'],
                'value' => static fn($m): int => (int)($blockCounts[$m->id] ?? 0),
            ],
            [
                'attribute' => 'status',
                'format' => 'raw',
                'filter' => Constant::getPageStatus(),
                'value' => static fn($m): string => Html::tag(
                    'span',
                    Html::encode(Constant::getPageStatus((int)$m->status)),
                    ['class' => 'badge text-bg-' . ((int)$m->status === Constant::PAGE_ACTIVE ? 'success' : 'secondary')]
                ),
            ],
            ['attribute' => 'domain', 'label' => t('backend', 'Domain'), 'enableSorting' => false],
            [
                'class' => yii\grid\ActionColumn::class,
                'template' => '{update} {delete}',
                'buttons' => [
                    'update' => static fn($url): string => Html::a(t('backend', 'Edit'), $url, ['class' => 'btn btn-sm btn-primary']),
                    'delete' => static fn($url): string => Html::a(t('backend', 'Delete'), $url, [
                        'class' => 'btn btn-sm btn-outline-danger',
                        'data-method' => 'post',
                        'data-confirm' => t('backend', 'Delete this page and its block placements?'),
                    ]),
                ],
            ],
        ],
    ]) ?>
</div>
