<?php

declare(strict_types=1);

use backend\modules\pb\models\pb\Block;
use yii\bootstrap5\Html;

/**
 * @var Block $model
 * @var backend\modules\pb\services\BlockCatalog $catalog
 */
$used = (int)$model->usage;
?>
<div class="card h-100 pb-block-card">
    <div class="card-body">
        <h6 class="card-title mb-1"><?= Html::a(Html::encode($model->name), ['update', 'id' => $model->id]) ?></h6>
        <p class="mb-2">
            <span class="badge text-bg-info"><?= Html::encode($catalog->typeLabel((string)$model->type)) ?></span>
            <span class="badge text-bg-<?= $used > 0 ? 'primary' : 'light' ?>"><?= $used ?> <?= t('backend', 'placements') ?></span>
        </p>
        <small class="text-muted">#<?= (int)$model->id ?> · <?= Yii::$app->formatter->asRelativeTime((int)$model->updated_at) ?></small>
    </div>
    <div class="card-footer bg-transparent">
        <?= Html::a(t('backend', 'Edit'), ['update', 'id' => $model->id], ['class' => 'btn btn-sm btn-primary']) ?>
        <?= Html::a(t('backend', 'Used on'), ['update', 'id' => $model->id, 'tab' => 'usage'], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
        <?= Html::a(t('backend', 'Duplicate'), ['duplicate', 'id' => $model->id], ['class' => 'btn btn-sm btn-outline-secondary', 'data-method' => 'post']) ?>
        <?= Html::a(t('backend', 'Delete'), ['delete', 'id' => $model->id], [
            'class' => 'btn btn-sm btn-outline-danger float-end' . ($used > 0 ? ' disabled' : ''),
            'data-method' => 'post',
            'data-confirm' => t('backend', 'Delete this block?'),
            'title' => $used > 0 ? t('backend', 'Remove it from the pages first.') : '',
        ]) ?>
    </div>
</div>
