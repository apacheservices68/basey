<?php
use common\models\Article;
use template\desktop\family\services\ArticleFeed as Feed;
use yii\helpers\Html;

/**
 * @var Article|null $lead
 * @var Article[] $items
 */
?>
<section class="fm-hero">
    <?php if ($lead): ?>
        <a class="fm-hero-lead" href="<?= Feed::articleUrl($lead) ?>">
            <img src="<?= Feed::thumbnail($lead) ?>" alt="<?= Html::encode($lead->title) ?>">
            <span class="fm-hero-caption"><?= Html::encode($lead->title) ?></span>
        </a>
    <?php endif ?>
    <div class="fm-hero-side">
        <?php foreach ($items as $item): ?>
            <a class="fm-hero-item" href="<?= Feed::articleUrl($item) ?>">
                <img src="<?= Feed::thumbnail($item) ?>" alt="">
                <span><?= Html::encode($item->title) ?></span>
            </a>
        <?php endforeach ?>
    </div>
</section>
