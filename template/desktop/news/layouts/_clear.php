<?php
/**
 * Created by PhpStorm.
 * Author: Vinh Banh <apacheservices68@gmail.com>
 */
use yii\helpers\Html;
use template\desktop\news\assets\NewsAsset;
NewsAsset::register($this);
?>
<?php $this->beginPage();?>
    <!DOCTYPE html>
    <html lang="<?php echo Yii::$app->language ?>">
    <head>
        <meta charset="<?php echo Yii::$app->charset ?>"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?php echo Html::encode($this->title) ?></title>
        <?php $this->head() ?>
        <?php echo Html::csrfMetaTags() ?>
        <!--
        Register meta tags here
        -->
    </head>
    <body>
    <?php $this->beginBody() ?>
    <?php echo $content ?>
    <?php $this->endBody() ?>
    </body>
    </html>

<?php $this->endPage();?>