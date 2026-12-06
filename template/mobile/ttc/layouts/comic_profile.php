<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 26/03/2019
 * Time: 15:36
 */
use template\components\TemplateHelpers;
use template\widgets\BlockRenderTemplateWidget;
?>
<?php $this->beginContent('@template/mobile/ttc/layouts/base.php'); ?>
<?php $layout_asset = \template\components\TemplateHelpers::publishAsset(Yii::getAlias(TemplateHelpers::getAssetsSourcePath(dirname(__FILE__)))) ?>
    <div id="wrapper" class="homepage">
        <div class="menu">
            <?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '0', 'layout_asset' => $layout_asset]); // Header?>
        </div>
        <!-- Page Content-->
        <div id="page-content-wrapper">
            <section class="content">
                <div class="hightlight hightlight-bh">

                        <?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '1', 'layout_asset' => $layout_asset]); // Main?>

                    <ul class="nav nav-tabs tabs-bh tabs-bh-6" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Bài mới tác giả khác</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="author-tab" data-toggle="tab" href="#author" role="tab" aria-controls="author" aria-selected="false">Tất cả tác giả</a>
                        </li>
                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                            <?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '2', 'layout_asset' => $layout_asset]); // Left?>
                        </div>
                        <div class="tab-pane fade" id="author" role="tabpanel" aria-labelledby="author-tab">
                            <?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '3', 'layout_asset' => $layout_asset]); // Right?>
                        </div>
                    </div>
                </div>
            </section>
        </div>
<!--   footer-->
    </div>
    <!-- <a href="javascript:void(0)" title="top" class="btn-top"><i class="fa fa-caret-up"></i></a>-->
    <!-- /#wrapper-->
<?php $this->endContent();?>