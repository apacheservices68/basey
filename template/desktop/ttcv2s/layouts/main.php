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
<?php $this->beginContent('@template/desktop/ttcv2s/layouts/base.php'); ?>
<?php $layout_asset = TemplateHelpers::publishAsset(Yii::getAlias(TemplateHelpers::getAssetsSourcePath(dirname(__FILE__)))) ?>
<!-- Navigation -->

<section class="page-section page-section-top">
    <div class="container">
        <?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '0', 'layout_asset' => $layout_asset]); //owl-carousel Slider?>
    </div>
</section>
<section class="page-section">
    <div class="container">
        <div class="d-flex">
            <section class="content">
                <?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '1', 'layout_asset' => $layout_asset]); //LeftContent?>
            </section>
            <?= $this->render('views/right_sider_bar') ?>
        </div>
    </div>
</section>
<div class="container">
    <div class="row">
        <?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '2', 'layout_asset' => $layout_asset]); //BottonContent?>
    </div>
</div>

<div class="banner-bottom">
    <a href="#" title="">
        <img src="img/banner-top.jpg" alt="">
    </a>
</div>

<?php $this->endContent(); ?>
