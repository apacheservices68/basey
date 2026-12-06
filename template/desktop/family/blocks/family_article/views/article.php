<?php
use common\models\Article;
use common\models\Term;
use template\desktop\family\services\ArticleFeed as Feed;
use yii\helpers\Html;

/**
 * @var Article $article
 * @var Term|null $term
 * @var Article[] $related
 */
?>
<article class="fm-article">
    <?php if ($term): ?>
        <nav class="fm-crumb"><a href="/home.htm">Trang chủ</a> / <a href="<?= Feed::termUrl($term) ?>"><?= Html::encode($term->name) ?></a></nav>
    <?php endif ?>
    <h1><?= Html::encode($article->title) ?></h1>
    <div class="fm-meta"><?= Html::encode($article->author_name ?: 'Ban biên tập') ?> · <?= Yii::$app->formatter->asDate($article->published_at, 'php:d/m/Y H:i') ?></div>
    <p class="fm-sapo"><?= Html::encode($article->excerpt) ?></p>
    <div class="fm-body-text"><?= $article->body ?></div>
</article>
<?php if ($related): ?>
    <section class="fm-section">
        <h2 class="fm-box-title">Tin liên quan</h2>
        <div class="row">
            <?php foreach ($related as $item): ?>
                <div class="col-sm-6 col-md-4">
                    <a class="fm-card-lead" href="<?= Feed::articleUrl($item) ?>">
                        <img src="<?= Feed::thumbnail($item) ?>" alt="">
                        <h4><?= Html::encode($item->title) ?></h4>
                    </a>
                </div>
            <?php endforeach ?>
        </div>
    </section>
<?php endif ?>
