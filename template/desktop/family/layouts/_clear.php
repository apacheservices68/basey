<?php
# 12062026 Bare HTML shell shared by every family layout type.
# 12062026 Articles set view->title; other pages use the title the controller took from the page row.
use template\desktop\family\assets\FamilyAsset;
use yii\helpers\Html;

$bundle = FamilyAsset::register($this);
# 12062026 Favicon files live in the asset bundle; SVG for modern browsers, PNG as fallback and for iOS.
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/svg+xml', 'href' => $bundle->baseUrl . '/img/favicon.svg']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/png', 'sizes' => '32x32', 'href' => $bundle->baseUrl . '/img/favicon-32.png']);
$this->registerLinkTag(['rel' => 'apple-touch-icon', 'href' => $bundle->baseUrl . '/img/apple-touch-icon.png']);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Html::encode($this->title ?: ($this->context->pageTitle ?? '')) ?></title>
    <?= Html::csrfMetaTags() ?>
    <?php $this->head() ?>
</head>
<body class="fm-body">
<?php $this->beginBody() ?>
<?= $content ?>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
