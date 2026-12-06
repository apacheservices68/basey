<?php
use yii\helpers\Html;

/** @var object $block_model */
?>
<div class="form-group"><label>Number of related articles</label>
    <?= Html::input('number', 'Block[related]', $block_model->related, ['class' => 'form-control', 'min' => 0, 'max' => 12]) ?></div>
