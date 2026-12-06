<?php
use template\widgets\BlockRenderTemplateWidget;

/** @var array $page */
?>
<?php $this->beginContent('@template/desktop/family/layouts/_clear.php'); ?>
<?= BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '1']) ?>
<?php $this->endContent(); ?>
