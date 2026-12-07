<?php
use template\desktop\family\blocks\family_list\FamilyList;
use yii\helpers\Html;

/** @var object $block_model */
?>
<div class="form-group"><label>Term</label>
    <?= Html::dropDownList('Block[term]', $block_model->term, [0 => '— All —'] + FamilyList::terms(), ['class' => 'form-control']) ?></div>
<div class="form-group"><label>Big story picked by</label>
    <?= Html::dropDownList('Block[lead]', $block_model->lead, \template\desktop\family\blocks\family_hero\FamilyHero::leadOptions(), ['class' => 'form-control']) ?>
    <small class="text-muted">Priority is set per article (Utilities → Priority). 1 = biggest, newest first.</small></div>
<div class="form-group"><label>Number of stories (2-12)</label>
    <?= Html::input('number', 'Block[number]', $block_model->number, ['class' => 'form-control', 'min' => 2, 'max' => 12]) ?></div>
