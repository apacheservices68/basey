<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 26/12/2018
 * Time: 09:36
 */
?>
<?php
use yii\helpers\Html;
use template\desktop\ttcv2s\assets\Ttcv2sLayoutAssets;
Ttcv2sLayoutAssets::register($this);
?>
<?php $this->beginPage();?>
<!doctype html>
<!--[if IE 7]><html lang="en" class="ie7"></html><![endif]-->
<!--[if IE 8]><html lang="en" class="ie8"></html><![endif]-->
<!--[if IE 9]><html lang="en" class="ie9"></html><![endif]-->
<!-- [if gt IE 9] <!-->
<html lang="en">
<head>
    <?php $this->head() ?>
    <meta charset="utf-8" />
    <title>HOME | TUỔI TRẺ CƯỜI</title>
    <meta name="description" content="" />

    <meta name="keywords" content="" />
    <meta name="robots" content="index, follow" />
    <meta name="author" content="" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
</head>

<body>
<?php $this->beginBody() ?>
<?php echo $this->render('views/header') ?>
<?php echo $content ?>
<?php echo $this->render('views/footer') ?>
<?php $this->endBody() ?>
</body>
</html>

<?php $this->endPage();?>
