<?php
use yii\helpers\Html;

/**
 * @var array[] $items
 * @var array|null $term
 * @var string $title
 */
?>
<section class="fm-box">
    <?= $this->render('_title', ['title' => $title, 'term' => $term]) ?>
    <ul class="fm-list-mini">
        <?php foreach ($items as $item): ?>
            <li><a href="<?= $this->context->articleUrl($item) ?>"><img src="<?= $this->context->thumbnail($item) ?>" alt=""><span><?= Html::encode($item['title']) ?></span></a></li>
        <?php endforeach ?>
    </ul>
</section>
