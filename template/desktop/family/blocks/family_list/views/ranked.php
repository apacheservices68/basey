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
    <ol class="fm-ranked">
        <?php foreach ($items as $item): ?>
            <li><a href="<?= $this->context->articleUrl($item) ?>"><?= Html::encode($item['title']) ?></a></li>
        <?php endforeach ?>
    </ol>
</section>
