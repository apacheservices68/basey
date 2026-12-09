<?php
use yii\bootstrap4\LinkPager;
use yii\data\Pagination;
use yii\helpers\Html;

/**
 * @var array[] $items
 * @var Pagination|null $pager
 * @var array|null $term
 * @var string $title
 */
?>
<section class="fm-section">
    <?= $this->render('_title', ['title' => $title, 'term' => $term]) ?>
    <?php foreach ($items as $item): ?>
        <article class="fm-card">
            <a class="fm-card-thumb" href="<?= $this->context->articleUrl($item) ?>"><img src="<?= $this->context->thumbnail($item) ?>" alt=""></a>
            <div class="fm-card-body">
                <h3><a href="<?= $this->context->articleUrl($item) ?>"><?= Html::encode($item['title']) ?></a></h3>
                <p><?= Html::encode($item['excerpt']) ?></p>
                <time><?= Yii::$app->formatter->asDate($item['published_at'], 'php:d/m/Y H:i') ?></time>
            </div>
        </article>
    <?php endforeach ?>
    <?php if ($pager && $pager->pageCount > 1): ?>
        <?= LinkPager::widget(['pagination' => $pager, 'options' => ['class' => 'pagination justify-content-center']]) ?>
    <?php endif ?>
</section>
