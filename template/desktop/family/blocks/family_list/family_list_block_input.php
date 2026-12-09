<?php
use common\components\data\DataProvider;
use template\desktop\family\blocks\family_list\FamilyList;
use yii\helpers\Html;

/** @var object $block_model */
$c = ['class' => 'form-control'];
?>
<div class="form-group"><label>Title (empty = term name)</label><?= Html::textInput('Block[title]', $block_model->title, $c) ?></div>
<div class="form-group"><label>Term</label>
    <?= Html::dropDownList('Block[term]', $block_model->term, [FamilyList::TERM_ALL => '— All —'] + FamilyList::terms(), $c) ?></div>
<div class="form-group"><label>Number (1-50)</label><?= Html::input('number', 'Block[number]', $block_model->number, $c + ['min' => 1, 'max' => 50]) ?></div>
<div class="form-group"><label>Style</label><?= Html::dropDownList('Block[style]', $block_model->style, FamilyList::STYLES, $c) ?></div>
<div class="form-group"><label>Order</label>
    <?= Html::dropDownList('Block[order]', $block_model->order, [DataProvider::ORDER_LATEST => 'Latest', DataProvider::ORDER_VIEWS => 'Most viewed'], $c) ?></div>
<div class="form-group"><label>Pagination</label><?= Html::dropDownList('Block[paginate]', $block_model->paginate, [0 => 'No', 1 => 'Yes'], $c) ?></div>
