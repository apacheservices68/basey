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
$lead = array_shift($items);
?>
<section class="fm-section">
    <?= $this->render('_title', ['title' => $title, 'term' => $term]) ?>
    <div class="row">
        <div class="col-md-6">
            <a class="fm-card-lead" href="<?= Feed::articleUrl($lead) ?>">
                <img src="<?= Feed::thumbnail($lead) ?>" alt="<?= Html::encode($lead->title) ?>">
                <h3><?= Html::encode($lead->title) ?></h3>
                <p><?= Html::encode($lead->excerpt) ?></p>
            </a>
        </div>
        <div class="col-md-6">
            <ul class="fm-list-mini">
                <?php foreach ($items as $item): ?>
                    <li><a href="<?= Feed::articleUrl($item) ?>"><img src="<?= Feed::thumbnail($item) ?>" alt=""><span><?= Html::encode($item->title) ?></span></a></li>
                <?php endforeach ?>
            </ul>
        </div>
    </div>
</section>
