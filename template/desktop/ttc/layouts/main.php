<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 03/01/2019
 * Time: 14:23
 */
use template\components\TemplateHelpers;
use template\widgets\BlockRenderTemplateWidget;
?>
<?php $this->beginContent('@template/desktop/ttc/layouts/base.php'); ?>
    <?php $layout_asset = \template\components\TemplateHelpers::publishAsset(Yii::getAlias(TemplateHelpers::getAssetsSourcePath(dirname(__FILE__)))) ?>
    <header>
        <?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '0', 'layout_asset' => $layout_asset]); // Header?>
    </header>

    <div class="main">
        <div class="container container__relative">
            <aside class="sidebar banner__aside" >
                <div class="sticky-top">
                    <a class="banner--content" target="_blank" href="https://pay.tuoitre.vn/dat-bao" style="display: block;">
                        <img src="https://cuoifly.tuoitre.vn/0/0/ttc/r/2019/12/16/datbao-1576494290.jpg" alt="">
                    </a>
                </div>
            </aside>
            <?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '1', 'layout_asset' => $layout_asset]); // Feature?>
            <span class="line-border"></span>
            <div class="outer outer-mid scrollToOne">
                <section class="content">
                    <?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '2', 'layout_asset' => $layout_asset]); // Left?>
                </section>
                <aside class="sidebar">
                    <?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '3', 'layout_asset' => $layout_asset]); // Right?>
                </aside>
            </div>
            <span class="line-border"></span>
            <?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '4', 'layout_asset' => $layout_asset]); // Main?>
        </div>
    </div>
<!--    <a class="banner--fixed" target="_blank" href="https://cutt.ly/TTC_Lich-2020-TTC"-->
<!--         style="position: fixed;bottom: 0;z-index: 10;-->
<!--                left: calc(1024px + (100vw - 1024px) / 2 );-->
<!--                margin-left: -15px;-->
<!--                width: 300px;">-->
<!--        <img src="https://cdncuoi.tuoitre.vn/ttc/r/2020/01/08/banner-chuctet-tuoitrecuoi-1578458341.gif" alt="">-->
<!--    </a>-->
    <!-- footer-->
    <a href="javascript:void(0)" title="top" class="btn-top"><i class="fa fa-chevron-up"></i></a>
<?php $this->endContent();?>
