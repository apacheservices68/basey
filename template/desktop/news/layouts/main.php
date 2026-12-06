<?php
use template\widgets\BlockRenderTemplateWidget;
use lib\single\ZyzHelpers;
?>
<?php //echo \zyz_external\counter\widgets\hitCounter\HitCounterWidget::widget([]);?>
<?php $this->beginContent('@template/desktop/news/layouts/_clear.php'); ?>
<div id="main-wrapper" class="homepage">
    <?php $layout_asset = ZyzHelpers::publishAsset(Yii::getAlias('@asset/desktop/news')) ?>
    <?php //  echo $this->renderFile('@template/desktop/news/layouts/html/navigation.php',['layout_asset' => $layout_asset[1]]);?>
    <?php echo BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '0', 'layout_asset' => $layout_asset[1]]); // Navigation?>
    <div class="container">
        <?php //echo $this->renderFile('@template/desktop/news/layouts/html/container.php',['layout_asset' => $layout_asset[1]]);?>
        <?php echo BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '1', 'layout_asset' => $layout_asset[1]]); // Container?>
    </div>
    <?php echo $this->renderFile('@template/desktop/news/layouts/html/footer.php',['layout_asset' => $layout_asset[1]]);?>
    <?php // echo BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '2', 'layout_asset' => $layout_asset]); // Footer?>
    <?php // echo BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '3', 'layout_asset' => $layout_asset[1]]); // Ads?>
</div>
<?php $this->endContent(); ?>