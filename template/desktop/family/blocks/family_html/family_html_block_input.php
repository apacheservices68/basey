<?php
use yii\helpers\Html;

/** @var object $block_model */
?>
<div class="form-group"><label>Title</label>
    <?= Html::textInput('Block[title]', $block_model->title, ['class' => 'form-control']) ?></div>
<div class="form-group"><label>CSS class</label>
    <?= Html::textInput('Block[css_class]', $block_model->css_class, ['class' => 'form-control']) ?></div>
<div class="form-group"><label>HTML</label>
    <?= Html::textarea('Block[html]', $block_model->html, ['class' => 'form-control', 'rows' => 8]) ?></div>
