<?php
?>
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
<section class="page-section">
    <div class="container">
        <?= BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '6', 'layout_asset' => $layout_asset]); // List character?>
        <div class="d-flex">
        <?= BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '7', 'layout_asset' => $layout_asset]); // List character?>
                <?= $this->render('views/_right_siderbar') ?>
        </div>
        <strong>
            <?= BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '8', 'layout_asset' => $layout_asset]); // List character?>
        </strong>

    </div>
  </section>
<strong>
    <?= BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '9', 'layout_asset' => $layout_asset]); // List character?>
</strong>
<?= $this->render('views/footer') ?>
<?php $this->endContent(); ?>

