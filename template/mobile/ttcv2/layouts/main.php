<?php use template\components\TemplateHelpers;
use template\widgets\BlockRenderTemplateWidget;
$this->beginContent('@template/mobile/ttcv2/layouts/base.php'); ?>
<?php $layout_asset = TemplateHelpers::publishAsset(Yii::getAlias(TemplateHelpers::getAssetsSourcePath(dirname(__FILE__)))) ?>
<?= $this->render('views/header') ?>
<?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '0', 'layout_asset' => $layout_asset]); // Main?>
<?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '1', 'layout_asset' => $layout_asset]); // Popup?>
<section class="page-section">
    <div class="container">
        <?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '2', 'layout_asset' => $layout_asset]); // List News?>
    </div>
</section>
    <!-- Footer -->
<?php echo $this->render('views/footer') ?>
<?php echo $this->render('views/modal') ?>
<?php echo $this->render('views/menu') ?>

<?php $this->endContent();?>

