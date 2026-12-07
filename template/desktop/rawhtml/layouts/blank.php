<?php
# 12072026 No shell, no assets, no framework markup: the output is only what the "Raw HTML" blocks of region 0 contain.
use template\widgets\BlockRenderTemplateWidget;

/** @var array $page */
?>
<?= BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '0']) ?>
