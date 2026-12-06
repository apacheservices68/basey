<?php
use template\widgets\BlockRenderTemplateWidget;
use lib\single\ZyzHelpers;
if(isset($page['breadcrumbs'])){
    array_shift($page['breadcrumbs']);
}
?>
<?php $this->beginContent('@template/desktop/news/layouts/_clear.php'); ?>
    <div id="main-wrapper" class="homepage">
        <?php $layout_asset = ZyzHelpers::publishAsset(Yii::getAlias('@asset/desktop/news')) ?>
        <?php //  echo $this->renderFile('@template/desktop/news/layouts/html/navigation.php',['layout_asset' => $layout_asset[1]]);?>
        <?php echo BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '0', 'layout_asset' => $layout_asset[1]]); // Navigation?>
    <div class="signup-page">
        <div class="container">
            <?php echo BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '1', 'layout_asset' => $layout_asset[1]]); // Container?>
        </div>
    </div>
        <?php echo $this->renderFile('@template/desktop/news/layouts/html/footer.php',['layout_asset' => $layout_asset[1]]);?>
    </div>
<?php $this->endContent(); ?>