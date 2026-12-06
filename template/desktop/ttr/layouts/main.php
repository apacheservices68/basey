<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 21/12/2018
 * Time: 15:53
 */
?>
<?php
use template\components\TemplateHelpers;
use template\widgets\BlockRenderTemplateWidget;
?>
<?php $this->beginContent('@template/desktop/ttr/layouts/base.php'); ?>
<?php $layout_asset = \template\components\TemplateHelpers::publishAsset(Yii::getAlias(TemplateHelpers::getAssetsSourcePath(dirname(__FILE__)))) ?>
<!-- Navigation -->
<nav class="navbar navbar-expand-lg bg-secondary fixed-top text-uppercase" id="mainNav">
    <div class="container">
        <a class="navbar-brand js-scroll-trigger" href="#page-top"><img src="assets/img/logo.png" alt=""></a>
        <?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '0', 'layout_asset' => $layout_asset]); // Nav?>
    </div>
</nav>
<section class="main">
    <div class="container">
        <!-- banner -->
        <div class="block-banner">
            <img src="assets/img/banner-980x90.jpg" alt="">
        </div>
        <h2 class="title-secondary">Khám phá danh mục</h2>
        <div class="block-category-1">
            <div class="row">
                <?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '2', 'layout_asset' => $layout_asset]); // Main?>
            </div>
        </div>
    </div>
</section>
<!-- Footer -->
<footer class="footer">
    <?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '5', 'layout_asset' => $layout_asset]); // Footer?>
</footer>
<!-- Scroll to Top Button (Only visible on small and extra-small screen sizes) -->
<div class="scroll-to-top d-lg-none position-fixed ">
    <a class="js-scroll-trigger d-block text-center text-white rounded" href="#page-top">
        <i class="fa fa-chevron-up"></i>
    </a>
</div>
<?php $this->endContent(); ?>
