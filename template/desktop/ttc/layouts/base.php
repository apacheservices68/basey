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
use template\desktop\ttc\assets\TtcDesktopAssets;
TtcDesktopAssets::register($this);
?>
<?php $this->beginPage();
$keyword = !empty(z()->dbHelper->getKeyStorageItem('frontend.extend.keyword')) ? z()->dbHelper->getKeyStorageItem('frontend.extend.keyword'). ', ' : "";
?>
<!DOCTYPE HTML>
<html lang="<?php echo Yii::$app->language ?>">

<head>
    <?php $this->head() ?>
    <meta charset="<?php echo Yii::$app->charset ?>" />
    <title><?php echo Html::encode(!empty($this->title) ? $this->title : $this->context->pageTitle) ?></title>
    <meta name="description" content="<?php echo Html::encode($this->context->description) ?>" />
    <meta name="keywords" content="<?= $keyword ?>" />
    <meta name="robots" content="index, follow" />
    <meta name="author" content="" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="p:domain_verify" content="c887d0c48da220e25e93a33a1de292ba"/>
    <meta name="admicro-site-verification" content="4bc6b7519700cccacd67a2c3b0ff10a5" />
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
    <?php
    $slug = !empty(q()->get('slug')) ? q()->get('slug') : 'home';
    ?>
    <script type="text/javascript">
        var _ADM_Channel  = "<?=getAdsChannel($slug)?>";
    </script>

    <link rel="stylesheet" type="text/css" href="https://quangcao.tuoitre.vn/static/js/cms_ads.css" />
    <script async type="text/javascript" src="//quangcao.tuoitre.vn/static/js/cms_ads.js"></script>

    <script type="text/javascript">
        var arfAsync = arfAsync || [];
    </script>

    <script id="arf-core-js" onerror="window.admerrorload=true;" src="//media1.admicro.vn/cms/Arf.min.js" async></script>
    <script data-ad-client="ca-pub-9546207977613569" async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
    <?php $domain = (env('APP_ENV') == 'production') ? getenv('FRONTEND_CDN_URL') : getenv('FRONTEND_URL');?>
    <script type="application/ld+json">
        {
            "@context" : "http://schema.org",
            "@type" : "WebSite",
            "name" : "<?=$this->context->pageTitle?>",
            "alternateName" : "<?=$this->context->description?>",
            "url": "<?= $domain . $_SERVER['REQUEST_URI']?>",
            "logo": "https://cdncuoi.tuoitre.vn/ttc/source/img/logo-pc.png"
        }
    </script>
    <style>
        .tt-vplayer-content {position: relative;height: 0;padding-bottom: 56.25%;background-color: black;}
    </style>
    <?php echo $this->render('views/analytics') ?>
    <!-- Matomo -->
<!--    <script type="text/javascript">-->
<!--        var _paq = window._paq || [];-->
<!--        /* tracker methods like "setCustomDimension" should be called before "trackPageView" */-->
<!--        _paq.push(['trackPageView']);-->
<!--        _paq.push(['enableLinkTracking']);-->
<!--        (function() {-->
<!--            var u="https://cuoituoitrevn.matomo.cloud/";-->
<!--            _paq.push(['setTrackerUrl', u+'matomo.php']);-->
<!--            _paq.push(['setSiteId', '1']);-->
<!--            var d=document, g=d.createElement('script'), s=d.getElementsByTagName('script')[0];-->
<!--            g.type='text/javascript'; g.async=true; g.defer=true; g.src='//cdn.matomo.cloud/cuoituoitrevn.matomo.cloud/matomo.js'; s.parentNode.insertBefore(g,s);-->
<!--        })();-->
<!--    </script>-->
    <!-- End Matomo Code -->
    <?php echo $this->render('views/facebook-pixel')?>
</head>
<body id="page-top">
<script>
    fbq('track', 'ViewContent');
</script>
<?php $this->beginBody();?>
<?php echo $this->render('views/header') ?>
<?php echo $content ?>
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
<?php echo $this->render('views/footer') ?>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage(); ?>
