<?php
/**
 * @author : QuocHoi
 * @time ../11/2019
 * email :giang.nam1401@gmail.com
 * @package : template\desktop\ttcv2
 */
?>
<?php
use template\components\TemplateHelpers;
use template\widgets\BlockRenderTemplateWidget;
?>
<?php $this->beginContent('@template/desktop/ttcv2/layouts/base.php'); ?>
<?php $layout_asset = TemplateHelpers::publishAsset(Yii::getAlias(TemplateHelpers::getAssetsSourcePath(dirname(__FILE__)))) ?>
<?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '0', 'layout_asset' => $layout_asset]); // Main?>
<section class="page-section">
    <div class="container">
        <div class="d-flex">
            <section class="content">
                <?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '1', 'layout_asset' => $layout_asset]); // Left Section?>
            </section>
            <?= $this->render('views/_right_siderbar') ?>
        </div>
    </div>
</section>
<?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '5', 'layout_asset' => $layout_asset]); // 3 Cate?>
<?= $this->render('views/footer') ?>
<?php $this->endContent(); ?>
