<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 21/12/2018
 * Time: 15:46
 */

use template\desktop\ttr\assets\ThiTruongDesktopAssets;
ThiTruongDesktopAssets::register($this);
//print_r(TemplateAssets::register($this));exit();
?>

<?php $this->beginPage();?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <?php $this->head()?>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="description" content="">
        <meta name="author" content="">
        <title>TUOITRE | THỊ TRƯỜNG</title>
    </head>

    <body id="page-top">
    <?php $this->beginBody() ?>
    <?php echo $content ?>
    <?php $this->endBody() ?>
    </body>
</html>

<?php $this->endPage();?>