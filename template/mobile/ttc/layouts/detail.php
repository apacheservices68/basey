<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 03/01/2019
 * Time: 14:55
 */
use template\components\TemplateHelpers;
use template\widgets\BlockRenderTemplateWidget;
?>
<?php $this->beginContent('@template/mobile/ttc/layouts/base.php'); ?>
<?php $layout_asset = TemplateHelpers::publishAsset(Yii::getAlias(TemplateHelpers::getAssetsSourcePath(dirname(__FILE__)))) ?>
    <div id="wrapper" class="homepage">
        <div class="menu">
            <?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '0', 'layout_asset' => $layout_asset]); // Header?>
        </div>
        <!-- Page Content-->
        <div id="page-content-wrapper">
            <section class="content">
                <?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '1', 'layout_asset' => $layout_asset]); // Main?>
            </section>
        </div>
<!--     footer-->
    </div>
    <!-- <a href="javascript:void(0)" title="top" class="btn-top"><i class="fa fa-caret-up"></i></a>-->
    <!-- /#wrapper-->
    <?=$this->render('views/search')?>
    <!-- /#modal read more-->
    <div id="modalReadmore" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" class="modal fade">
        <div role="document" class="modal-dialog">
            <div class="modal-content">
                <?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '2', 'layout_asset' => $layout_asset]); // Left?>
            </div>
        </div>
    </div>

<?php $this->endContent();?>