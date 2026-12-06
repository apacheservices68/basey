<?php
use common\models\Article;
use common\models\Term;
use template\desktop\family\services\ArticleFeed as Feed;
use yii\helpers\Html;

/**
 * @var Article[] $items
 * @var Term|null $term
 * @var string $title
 */
?>
<section class="fm-box">
    <?= $this->render('_title', ['title' => $title, 'term' => $term]) ?>
    <ul class="fm-list-mini">
        <?php foreach ($items as $item): ?>
            <li><a href="<?= Feed::articleUrl($item) ?>"><img src="<?= Feed::thumbnail($item) ?>" alt=""><span><?= Html::encode($item->title) ?></span></a></li>
        <?php endforeach ?>
    </ul>
</section>
