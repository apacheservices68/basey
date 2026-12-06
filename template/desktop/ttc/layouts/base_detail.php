<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 03/01/2019
 * Time: 14:12
 */
?>
<?php
use yii\helpers\Html;
use template\desktop\ttc\assets\TtcAssetDetailPage;

TtcAssetDetailPage::register($this);
?>
<?php $this->beginPage(); ?>
<!DOCTYPE HTML>
<html lang="<?php echo Yii::$app->language ?>">

<head>
    <?php $this->head() ?>
    <meta charset="<?php echo Yii::$app->charset ?>" />
    <title><?php echo Html::encode(!empty($this->title) ? $this->title : $this->context->pageTitle) ?></title>
    <meta name="author" content="" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="p:domain_verify" content="c887d0c48da220e25e93a33a1de292ba"/>
    <link rel="shortcut icon" href="<?php echo z()->getHomeUrl(); ?>/favicon_ttc.ico" type="image/x-icon" />
    <?php echo Html::csrfMetaTags() ?>
    <!--
    Register meta tags here
    -->
    <!--
    if lt IE 9
    script(src='https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js')
    script(src='https://oss.maxcdn.com/respond/1.4.2/respond.min.js')
    p.browsehappy
    | You are using an
    strong outdated
    |  browser. Please
    a(href='http://browsehappy.com/') upgrade your browser
    |  to improve your experience.
    -->
    <noscript>JavaScript is off. Please enable to view full site. </noscript>
    <script type="text/javascript">
        var arfAsync = arfAsync || [];
        var _ADM_Channel = '<?php echo getADMChanel(); ?>';
    </script>
    <script id="arf-core-js" onerror="window.admerrorload=true;" src="//media1.admicro.vn/cms/Arf.min.js" async></script>
    <script type="text/javascript" src="//bgadx.com/hbd?hid=50&t=1562639375&k=5d23fc0f4b058" async></script>
    <style>
        .tt-vplayer-content {position: relative;height: 0;padding-bottom: 56.25%;background-color: black;}
    </style>
    <?php echo $this->render('views/analytics') ?>
    <?php echo $this->render('views/facebook-pixel')?>
</head>
<body id="page-top">
<script>
    fbq('track', 'ViewContent');
</script>
<?php $this->beginBody() ?>
<?php echo $this->render('views/header') ?>
<?php echo $content ?>
<?php echo $this->render('views/footer') ?>
<?php
$domain = detectDomain();
$idDomain = env('APP_IDDOMAIN') ? env('APP_IDDOMAIN') : "$domain";
$idDomainCM = env('APP_IDDOMAIN_CM') ? env('APP_IDDOMAIN_CM') : "$domain";
$idDomainapi = env('APP_IDDOMAIN_API') ? env('APP_IDDOMAIN_API') : "$domain";
$idDoaminRs = env('VCC_RESIZE_CDN') ? env('VCC_RESIZE_CDN') : "$domain";
$keyThemeSticker = getKeyCdnByType(\common\components\constants\comments\ConstantComments::TYPE_LIST_SK_THEME);
$keySticker = getKeyCdnByType(\common\components\constants\comments\ConstantComments::TYPE_LIST_STICKER);
$domainCdnHtml = env('VCC_HTML_CDN') ? env('VCC_HTML_CDN') : 'https://cdnhtmcuoi.tuoitre.vn';
$js = <<<JS

var AppConfig = {
        domain: window.location.hostname,
        idDomain: "$idDomain",
        idDomainCM: "$idDomainCM",
        idDomainAPI: "$idDomainapi",
        idDomainRs: "$idDoaminRs",
        keyThemeSticker: "$keyThemeSticker",
        keySticker: "$keySticker",
        domainCdnHtml: "$domainCdnHtml"
    };
JS;
$this->registerJS($js, \yii\web\View::POS_HEAD);
?>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage(); ?>
