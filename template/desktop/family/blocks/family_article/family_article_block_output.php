<?php
use yii\helpers\Html;

/**
 * @var array $article
 * @var array|null $term
 * @var array[] $related
 */
# 12072026 SEO from the article form: meta description and keywords are columns, so they travel in the Redis row.
if (!empty($article['description'])) {
    $this->registerMetaTag(['name' => 'description', 'content' => $article['description']], 'description');
}
if (!empty($article['keyword'])) {
    $this->registerMetaTag(['name' => 'keywords', 'content' => $article['keyword']], 'keywords');
}
?>
<article class="fm-article">
    <?php if ($term): ?>
        <nav class="fm-crumb"><a href="/home.htm">Trang chủ</a> / <a href="<?= $this->context->termUrl($term) ?>"><?= Html::encode($term['name']) ?></a></nav>
    <?php endif ?>
    <h1><?= Html::encode($article['title']) ?></h1>
    <div class="fm-meta"><?= Html::encode(($article['author_name'] ?? '') ?: 'Ban biên tập') ?> · <?= Yii::$app->formatter->asDate($article['published_at'], 'php:d/m/Y H:i') ?> · <?= number_format((int)$article['views'], 0, ',', '.') ?> lượt xem</div>
    <p class="fm-sapo"><?= Html::encode($article['excerpt']) ?></p>
    <div class="fm-body-text"><?= \common\components\resource\ResourceUrlCodec::default()->expand((string)(($article['content'] ?? '') ?: ($article['body'] ?? ''))) ?></div>
</article>
<?php # 12072026 Page-view pixel: counts through the hit counter (Redis), never through MySQL. ?>
<?= \common\components\hit\HitPixel::tag((int)$article['id']) ?>
<?php if ($related): ?>
    <section class="fm-section">
        <h2 class="fm-box-title">Tin liên quan</h2>
        <div class="row">
            <?php foreach ($related as $item): ?>
                <div class="col-sm-6 col-md-4">
                    <a class="fm-card-lead" href="<?= $this->context->articleUrl($item) ?>">
                        <img src="<?= $this->context->thumbnail($item) ?>" alt="">
                        <h4><?= Html::encode($item['title']) ?></h4>
                    </a>
                </div>
            <?php endforeach ?>
        </div>
    </section>
<?php endif ?>
