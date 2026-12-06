<?php
use yii\helpers\Html;

?>
<?php $this->beginPage() ?>
    <!DOCTYPE html>
    <html lang="<?php echo z()->language ?>">
    <head>
        <meta charset="<?php echo z()->charset ?>">
        <?php $this->head() ?>
    </head>
    <?php echo Html::beginTag('body', [])?>
    <div>
        <div id="loading_layer" style="display:none"><img src="/img/ajax_loader.gif" alt=""/></div>
        <?php $this->beginBody() ?>
        <?php echo $content ?>
        <?php $this->endBody() ?>
    </div>
    <?php echo Html::endTag('body') ?>
    </html>
<?php $this->endPage() ?>