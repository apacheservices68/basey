<?php

declare(strict_types=1);

use backend\modules\pb\assets\PageBuilderAsset;
use yii\bootstrap5\Html;
use yii\widgets\ListView;

/**
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $provider
 * @var string|null $q
 * @var string|null $type
 * @var array $types type id => label
 * @var backend\modules\pb\services\BlockCatalog $catalog
 */
PageBuilderAsset::register($this);
$this->title = t('backend', 'Block library');
$this->params['breadcrumbs'][] = ['label' => t('backend', 'Dynamic Page'), 'url' => ['page/index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="block-index">
    <form method="get" class="form-inline mb-3">
        <input type="search" name="q" value="<?= Html::encode($q) ?>" class="form-control me-2" placeholder="<?= Html::encode(t('backend', 'Search blocks…')) ?>">
        <?= Html::dropDownList('type', $type, $types, ['class' => 'form-control me-2', 'prompt' => t('backend', 'All types')]) ?>
        <button class="btn btn-outline-primary me-2"><?= t('backend', 'Filter') ?></button>
        <?= Html::a(t('backend', 'New block'), ['create'], ['class' => 'btn btn-success ms-auto']) ?>
    </form>
    <?= ListView::widget([
        'dataProvider' => $provider,
        'itemView' => '_card',
        'viewParams' => ['catalog' => $catalog],
        'options' => ['class' => 'row'],
        'itemOptions' => ['class' => 'col-md-6 col-xl-4 mb-4'],
        'layout' => "{items}\n<div class=\"col-12\">{pager}</div>",
        'emptyText' => t('backend', 'No block matches.'),
        'emptyTextOptions' => ['class' => 'col-12 text-muted'],
    ]) ?>
</div>
