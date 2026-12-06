<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 26/12/2018
 * Time: 09:37
 */
?>
<?php
use template\components\TemplateHelpers;
use template\widgets\BlockRenderTemplateWidget;
?>
<?php $this->beginContent('@template/desktop/tl/layouts/base.php'); ?>
<?php $layout_asset =\template\components\TemplateHelpers::publishAsset(Yii::getAlias(TemplateHelpers::getAssetsSourcePath(dirname(__FILE__)))) ?>
<!-- Navigation -->

<?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '0', 'layout_asset' => $layout_asset]); // Nav?>

<?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '1', 'layout_asset' => $layout_asset]); // Main?>

<?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '2', 'layout_asset' => $layout_asset]); // Footer?>

<?php $this->endContent(); ?>
