<?php
use yii\helpers\Html;
use yii\widgets\Menu;

/**
 * @var array|null $menu
 * @var string $brand
 * @var string $tagline
 */
?>
<div class="fm-topbar">
    <div class="container d-flex justify-content-between">
        <span><?= Html::encode(date('d/m/Y')) ?></span>
        <span class="d-none d-md-inline"><?= Html::encode($tagline) ?></span>
    </div>
</div>
<div class="container fm-brandbar">
    <a class="fm-brand" href="/home.htm"><span class="fm-brand-mark">N</span><?= Html::encode($brand) ?></a>
</div>
<nav class="fm-navbar"><div class="container"><?= $menu === null ? '' : Menu::widget(['items' => $menu, 'options' => ['tag' => 'ul', 'class' => 'fm-nav']]) ?></div></nav>
