<?php
/**
 * Created by PhpStorm.
 * User: quocdaijr
 * Date: 03/01/2019
 * Time: 14:12
 */
?>
<?php

use common\components\constants\comments\ConstantComments;
use template\components\ttc\TtcHelpers;
use template\constants\ttc\TtcConstants;use yii\helpers\Html;
use template\mobile\ttcv2\assets\Ttcv2MobileAssets;

Ttcv2MobileAssets::register($this);
?>
<?php $this->beginPage(); ?>
<!DOCTYPE html>
<!--if IE 7html.ie7(lang="en")
-->
<!--if IE 8html.ie8(lang="en")
-->
<!--if IE 9html.ie9(lang="en")
-->
<!--if gt IE 9| [if gt IE 9]
-->
<html lang="<?php echo Yii::$app->language ?>">
<!-- <![endif]-->

<head>
    <?php $this->head() ?>
    <meta charset="<?php echo Yii::$app->charset ?>">
    <title><?php echo Html::encode(!empty($this->title) ? $this->title : $this->context->pageTitle) ?></title>
    <meta name="description" content="<?php echo Html::encode($this->context->description) ?>">
    <meta name="keywords" content="">
    <meta name="robots" content="index, follow">
    <meta name="author" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="p:domain_verify" content="c887d0c48da220e25e93a33a1de292ba"/>
    <meta name="admicro-site-verification" content="4bc6b7519700cccacd67a2c3b0ff10a5" />
    <link rel="shortcut icon" href="<?php echo z()->getHomeUrl(); ?>/favicon_ttcv2.ico" type="image/x-icon">
    <?php echo Html::csrfMetaTags() ?>
<!--    <script data-src="http://cdnjs.cloudflare.com/ajax/libs/modernizr/2.8.2/modernizr.js" class="lazy"></script>-->
    <!--
    if lt IE 9
    script(class="lazy" data-src='https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js')
    script(class="lazy" data-src='https://oss.maxcdn.com/respond/1.4.2/respond.min.js')
    p.browsehappy
    | You are using an
    strong outdated
    |  browser. Please
    a(href='http://browsehappy.com/') upgrade your browser
    |  to improve your experience.
    -->
    <noscript>JavaScript is off. Please enable to view full site. </noscript>
    <?php $domain = (env('APP_ENV') == 'production') ? getenv('FRONTEND_CDN_URL') : getenv('FRONTEND_URL');?>

    <link rel="stylesheet" type="text/css" href="https://quangcao.tuoitre.vn/static/js/cms_ads.css" />
    <script async type="text/javascript" src="https://quangcao.tuoitre.vn/static/js/cms_ads.js"></script>

    <script type="text/javascript">
        var arfAsync = arfAsync || [];
    </script>
    <script async="" src="https://static.amcdn.vn/tka/cdn.js" type="text/javascript"></script>
    <script id="arf-core-js" onerror="window.admerrorload=true;" src="//media1.admicro.vn/cms/Arf.min.js" async></script>
    <script type="application/ld+json">
        {
            "@context" : "http://schema.org",
            "@type" : "WebSite",
            "name" : "<?=$this->context->pageTitle?>",
            "alternateName" : "<?=$this->context->description?>",
            "url": "<?= $domain . $_SERVER['REQUEST_URI']?>",
            "logo": "https://cdncuoi.tuoitre.vn/ttc/source/img/logo-pc.png",
            "potentialAction" : {
                "@type" : "SearchAction",
                "target" : "https://cuoi.tuoitre.vn/tim-kiem?q={search_term}",
                "query-input" : "required name=search_term"
            }
        }
    </script>
    <style>
        .tt-vplayer-content {position: relative;height: 0;padding-bottom: 56.25%;background-color: black;}
        div.fb-like>span>iframe{
            border-radius: 13px;
        }
    </style>
    <?php echo $this->render('views/analytics') ?>
    <?php echo $this->render('views/facebook-pixel')?>
</head>
<body>
<script>
    window.fbAsyncInit = function() {
        FB.init({
            appId: '567119830804487',
            xfbml: true,
            version: 'v2.5'
        });
    }
</script>
<?php $this->beginBody() ?>
<?php echo $content ?>
<?php
$domain = detectDomain();
$idDomain = env('APP_IDDOMAIN') ? env('APP_IDDOMAIN') : "$domain";
$idDomainCM = env('APP_IDDOMAIN_CM') ? env('APP_IDDOMAIN_CM') : "$domain";
$idDomainapi = env('APP_IDDOMAIN_API') ? env('APP_IDDOMAIN_API') : "$domain";
$idDoaminRs = env('VCC_RESIZE_CDN') ? env('VCC_RESIZE_CDN') : "$domain";
$idDomainRsVer2 = env('VCC_RESIZE_VER_2_CDN') ? env('VCC_RESIZE_VER_2_CDN') : "$domain";
$keyThemeSticker = getKeyCdnByType(ConstantComments::TYPE_LIST_SK_THEME);
$keySticker = getKeyCdnByType(ConstantComments::TYPE_LIST_STICKER);
$domainCdnHtml = env('VCC_HTML_CDN') ? env('VCC_HTML_CDN') : 'https://cdnhtmcuoi.tuoitre.vn';
$domainSendFile = env('DOMAIN_SEND_FILE') ? env('DOMAIN_SEND_FILE') : "https://api-confe.tuoitre.vn";
$domainGetCm = env('DOMAIN_GET_CM') ? env('DOMAIN_GET_CM') : "https://ttc_comment-ss-hn-1-vccloud.cdn.vccloud.vn";
$domainHandle = env('DOMAIN_HANDLE_CM') ? env('DOMAIN_HANDLE_CM') : "https://apicmfe.tuoitre.vn";
//------Tracking---------
$usrAgen =userAgent();
$ip=ip();
$url_track =getenv('EVENT_HOST_INFO');
$appid= getenv('APP_ID_TRACKER');
$trackLayout= TtcConstants::LAYOUT_TRACKER_OBJECT_V2;
$app_id_tracker=getenv('EVENT_APP_ID_TRACKER');
$keyMostView = TtcHelpers::getKeyMostview();
$pslug = q()->get('slug') ? q()->get('slug') : '';
$Adsurl = preg_replace('/((\/)\D+)\/(.*)/m', '$1', Yii::$app->request->getUrl());
if($pslug==='post' || $pslug==='post-video'){
    $shortAds ='/ttc/'.$Adsurl.'/detail/';
}else{
    $shortAds = $Adsurl == '/' ? '/ttc/home/' : '/ttc'."$Adsurl".'/';
}
$js = <<<JS
var _ADM_Channel  = "$shortAds";
var AppConfig = {
        domain: window.location.hostname,
        idDomain: "$idDomain",
        idDomainCM: "$idDomainCM",
        idDomainAPI: "$idDomainapi",
        idDomainRs: "$idDoaminRs",
        idDomainRsVer2: "$idDomainRsVer2",
        keyThemeSticker: "$keyThemeSticker",
        keySticker: "$keySticker",
        domainCdnHtml: "$domainCdnHtml",
        domainSendFile : "$domainSendFile",
        ut:"$url_track",
        ip:"$ip",
        usag:"$usrAgen",
        ai:"$appid",
        tl:"$trackLayout",
        aidt :"$app_id_tracker",
        keyMostView:"$keyMostView",
    };
var CommentConfig = {
    domainGetCm : "$domainGetCm",
    domainHandleCm : "$domainHandle",
}
JS;
$this->registerJS($js, \yii\web\View::POS_HEAD);
?>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage(); ?>
