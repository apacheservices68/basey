<?php
use yii\helpers\Html;

/**
 * @var array|null $lead
 * @var array[] $items
 * @var array|null $term
 * @var string $title
 */
?>
<section class="fm-section">
    <?= $this->render('_title', ['title' => $title, 'term' => $term]) ?>
    <div class="row">
        <div class="col-md-6">
            <?php if ($lead): ?>
                <a class="fm-card-lead" href="<?= $this->context->articleUrl($lead) ?>">
                    <img src="<?= $this->context->thumbnail($lead) ?>" alt="<?= Html::encode($lead['title']) ?>">
                    <h3><?= Html::encode($lead['title']) ?></h3>
                    <p><?= Html::encode($lead['excerpt']) ?></p>
                </a>
            <?php endif ?>
        </div>
        <div class="col-md-6">
            <ul class="fm-list-mini">
                <?php foreach ($items as $item): ?>
                    <li><a href="<?= $this->context->articleUrl($item) ?>"><img src="<?= $this->context->thumbnail($item) ?>" alt=""><span><?= Html::encode($item['title']) ?></span></a></li>
                <?php endforeach ?>
            </ul>
        </div>
    </div>
</section>
