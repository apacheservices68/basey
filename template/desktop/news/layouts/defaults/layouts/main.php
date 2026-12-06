<?php

use template\widgets\BlockRenderTemplateWidget;
use lib\single\ZyzHelpers;
?>
<?php $this->beginContent('@template/desktop/defaults/layouts/_clear.php'); ?>

<?php $layout_asset = ZyzHelpers::publishAsset(Yii::getAlias('@template/desktop/defaults/assets')) ?>
<?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '0', 'layout_asset' => $layout_asset]); // Navigation?>
<?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '1', 'layout_asset' => $layout_asset]); // Header?>
<div class="container">
    <div class="row">
        <?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '2', 'layout_asset' => $layout_asset]); // Main Content?>
        <?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '3', 'layout_asset' => $layout_asset]); // Sidebar?>
    </div>
</div>
<?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '4', 'layout_asset' => $layout_asset]); // Footer?>
<?php $this->endContent(); ?>
