<?php
use yii\helpers\Html;
use backend\assets\CleanLayoutHeadAsset;
use backend\assets\CleanLayoutEndAsset;

$bundle = CleanLayoutHeadAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?php echo Yii::$app->language ?>">
<head>
    <meta charset="<?php echo Yii::$app->charset ?>">
    <?php $this->head() ?>
</head>
<?php echo Html::beginTag('body', [])?>
<div>
    <div id="loading_layer" style="display:none"><img src="/img/ajax_loader.gif" alt=""/></div>
    <?php $this->beginBody() ?>
    <?php echo $content ?>
    <?php CleanLayoutEndAsset::register($this); ?>
    <?php $this->endBody() ?>
    <script>
        $(document).ready(function () {
            //* show all elements & remove preloader
            setTimeout('$("html").removeClass("js")', 1);


            var formHeight = $("form").height();
            if (formHeight !== null) {
                console.log(formHeight);
                $("body").attr('style', 'height:' + formHeight + 'px');
            }


        });
    </script>
</div>
<?php echo Html::endTag('body') ?>
</html>
<?php $this->endPage() ?>
