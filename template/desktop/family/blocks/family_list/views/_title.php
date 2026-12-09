<?php
use yii\helpers\Html;

/**
 * @var string $title
 * @var array|null $term
 */
?>
<?php if ($title !== ''): ?>
    <h2 class="fm-box-title"><?= $term ? Html::a(Html::encode($title), $this->context->termUrl($term)) : Html::encode($title) ?></h2>
<?php endif ?>
