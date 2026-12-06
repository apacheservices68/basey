<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 21/12/2018
 * Time: 16:15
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
<!--        <nav aria-label="breadcrumb">-->
<!--        </nav>-->
<!--        <div class="block-search">-->
<!--        </div>-->
        <?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '1', 'layout_asset' => $layout_asset]); // Search and Filter?>
        <div class="wrapper ui-rail">
            <section class="content">
                <?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '3', 'layout_asset' => $layout_asset]); // Content?>
            </section>
            <aside class="sidebar">
                <?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '4', 'layout_asset' => $layout_asset]); // Right SideBar?>
            </aside>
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
