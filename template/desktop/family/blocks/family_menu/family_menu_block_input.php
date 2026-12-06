<?php
use template\desktop\family\blocks\family_menu\FamilyMenu;
use yii\helpers\Html;

/** @var object $block_model */
?>
<div class="form-group"><label>Menu key</label>
    <?= Html::dropDownList('Block[menu_id]', $block_model->menu_id, FamilyMenu::menus(), ['class' => 'form-control']) ?></div>
<div class="form-group"><label>Brand</label>
    <?= Html::textInput('Block[brand]', $block_model->brand, ['class' => 'form-control']) ?></div>
<div class="form-group"><label>Tagline</label>
    <?= Html::textInput('Block[tagline]', $block_model->tagline, ['class' => 'form-control']) ?></div>
