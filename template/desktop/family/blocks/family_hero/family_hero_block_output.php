<?php
use yii\helpers\Html;

/**
 * @var array|null $lead
 * @var array[] $items
 */
?>
<section class="fm-hero">
    <?php if ($lead): ?>
        <a class="fm-hero-lead" href="<?= $this->context->articleUrl($lead) ?>">
            <img src="<?= $this->context->thumbnail($lead) ?>" alt="<?= Html::encode($lead['title']) ?>">
            <span class="fm-hero-caption"><?= Html::encode($lead['title']) ?></span>
        </a>
    <?php endif ?>
    <div class="fm-hero-side">
        <?php foreach ($items as $item): ?>
            <a class="fm-hero-item" href="<?= $this->context->articleUrl($item) ?>">
                <img src="<?= $this->context->thumbnail($item) ?>" alt="">
                <span><?= Html::encode($item['title']) ?></span>
            </a>
        <?php endforeach ?>
    </div>
</section>
