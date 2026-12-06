<?php
use yii\helpers\Html;

/**
 * @var string $title
 * @var string $html
 * @var string $class
 */
?>
<section class="fm-html <?= Html::encode($class) ?>">
    <?php if ($title !== ''): ?><h3 class="fm-box-title"><?= Html::encode($title) ?></h3><?php endif ?>
    <?= $html ?>
</section>
