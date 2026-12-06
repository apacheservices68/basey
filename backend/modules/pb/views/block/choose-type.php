<?php

declare(strict_types=1);

use backend\modules\pb\assets\PageBuilderAsset;
use yii\bootstrap5\Html;

/**
 * @var yii\web\View $this
 * @var array $types type id => label
 * @var string $layout
 */
PageBuilderAsset::register($this);
$embed = Yii::$app->request->get('embed');
$this->title = t('backend', 'Add new Block');
$this->params['breadcrumbs'][] = ['label' => t('backend', 'Block library'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="block-choose container-fluid pt-2">
    <h5><?= t('backend', 'Choose a block type') ?></h5>
    <input type="search" class="form-control mb-3" id="pb-type-filter" placeholder="<?= Html::encode(t('backend', 'Search block types…')) ?>">
    <div class="row" id="pb-type-grid">
        <?php foreach ($types as $id => $label): ?>
            <div class="col-md-4 col-xl-3 mb-3 pb-type-card" data-search="<?= Html::encode(mb_strtolower($label . ' ' . $id)) ?>">
                <?= Html::a(
                    '<strong>' . Html::encode($label) . '</strong><br><small class="text-muted">' . Html::encode((string)$id) . '</small>',
                    ['create', 'type' => $id, 'layout' => $layout, 'embed' => $embed],
                    ['class' => 'card card-body h-100 text-decoration-none']
                ) ?>
            </div>
        <?php endforeach; ?>
    </div>
    <?php if ($embed): ?>
        <button type="button" class="btn btn-outline-secondary mt-2" id="pb-embed-cancel"><?= t('backend', 'Cancel') ?></button>
    <?php endif; ?>
</div>
