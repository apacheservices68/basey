<?php
use yii\helpers\Html;

/** @var object $block_model */
?>
<div class="form-group"><label>HTML (the whole page: &lt;!DOCTYPE html&gt; ... &lt;/html&gt;)</label>
    <?= Html::textarea('Block[html]', $block_model->html, ['class' => 'form-control', 'rows' => 24, 'style' => 'font-family:monospace']) ?></div>
