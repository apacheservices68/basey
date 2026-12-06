<?php
use common\models\Term;
use template\desktop\family\services\ArticleFeed as Feed;
use yii\helpers\Html;

/**
 * @var string $title
 * @var Term|null $term
 */
?>
<?php if ($title !== ''): ?>
    <h2 class="fm-box-title"><?= $term ? Html::a(Html::encode($title), Feed::termUrl($term)) : Html::encode($title) ?></h2>
<?php endif ?>
