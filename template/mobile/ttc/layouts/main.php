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
<?php $this->beginContent('@template/mobile/ttc/layouts/base.php'); ?>
<?php $layout_asset = \template\components\TemplateHelpers::publishAsset(Yii::getAlias(TemplateHelpers::getAssetsSourcePath(dirname(__FILE__)))) ?>
<div id="wrapper" class="homepage">
    <div class="header">
        <nav style="background-color: #fff">
            <ul class="d-flex list-logo mb-0">
                <li class="fl"><a title="Tuổi Trẻ" href="https://tuoitre.vn/" rel="nofollow" target="_blank"><img src="<?=env('VCC_ASSET_CDN');?>/ttc/source/img/Tuoi-tre-online.png" alt="logo tuổi trẻ "></a></li>
                <li class="fl"><a title="Tuổi trẻ cuối tuần" href="https://cuoituan.tuoitre.vn/" rel="nofollow" target="_blank"><img src="<?=env('VCC_ASSET_CDN');?>/ttc/source/img/LogoTTCT.png" alt="logo tuổi trẻ TV"></a></li>
                <li class="fl"><a title="Tuổi trẻ TV" href="https://tv.tuoitre.vn/" rel="nofollow" target="_blank"><img src="<?=env('VCC_ASSET_CDN');?>/ttc/source/img/Tuoi-tre-tv.png" alt="logo tuổi trẻ TV"></a></li>
            </ul>
        </nav>
        <div class="menu">
            <?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '0', 'layout_asset' => $layout_asset]); // Header?>
        </div>
    </div>
    <!-- Page Content-->
    <div id="page-content-wrapper">
        <div class="ads-top">
            <zone id="k1hb7yyi"></zone>
            <script> arfAsync.push("k1hb7yyi");</script>
        </div>
        <section class="content">
            <?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '1', 'layout_asset' => $layout_asset]); // Main?>
        </section>
    </div>
<!--  footer-->
</div>
    <!-- <a href="javascript:void(0)" title="top" class="btn-top"><i class="fa fa-caret-up"></i></a>-->
    <!-- /#wrapper-->
<?php $this->endContent();?>