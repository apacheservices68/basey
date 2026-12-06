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
    <ol class="fm-ranked">
        <?php foreach ($items as $item): ?>
            <li><a href="<?= Feed::articleUrl($item) ?>"><?= Html::encode($item->title) ?></a></li>
        <?php endforeach ?>
    </ol>
</section>
