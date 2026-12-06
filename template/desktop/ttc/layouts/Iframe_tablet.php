<?php
use template\widgets\BlockRenderTemplateWidget;

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>TUỔI TRẺ CƯỜI | NỔI BẬT</title>
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="robots" content="index, follow">
    <meta name="author" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="shortcut icon" href="<?php echo z()->getHomeUrl(); ?>/favicon_ttc.ico" type="image/x-icon">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <style type="text/css">
        @import url("https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&subset=latin-ext,vietnamese");
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 0;
            font-family: Roboto, sans-serif
        }

        .outer-icon {
            position: absolute;
            right: 0;
            text-align: center;
            top: 0;
            line-height: 11px !important
        }

        .outer-icon .icon {
            background-image: url(https://cdncuoi.tuoitre.vn/ttc/source/img/16@2x.png);
            display: block;
            background-repeat: no-repeat;
            background-size: 16px auto;
            background-position: -2px -82px;
            width: 12px;
            height: 12px;
            content: '';
            margin: auto
        }

        .outer-icon .number {
            font-size: 10px;
            color: #d12728;
            display: block;
            line-height: 11px !important;
            font-weight: 500;
            margin-bottom: 2px
        }

        img {
            object-fit: cover;
            max-width: 100%;
            display: block;
            width: 100%;
            height: 100%;
            position: absolute;
            left: 0;
            top: 0
        }

        .thumb {
            display: block;
            position: relative;
            height: 0;
            padding-bottom: 70.35%
        }

        .art h3 {
            font-weight: 500;
            position: relative;
            font-size: 13px;
            margin-top: 10px;
            margin-bottom: 12px;
            box-orient: vertical;
            min-height: 25px;
            -webkit-box-orient: vertical;
            display: -webkit-box;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: normal;
            -webkit-line-clamp: 2;
            line-clamp: 2;
        }

        .art h3 a {
            color: #222;
            text-decoration: none
        }

        .art-b h3 {
            font-weight: 500;
            margin-bottom: 0;
            font-size: 1.17em;
        }

        .hasComment {
            padding-right: 15px
        }

        .art-b {}

        .outer-s {
            width: 27%;
            padding-left: 12px
        }

        .inner-box {
            display: flex
        }

        .title-style {
            font-size: 15px;
            font-weight: 700;
            color: #222;
            position: relative;
            padding: 12px 0 9px 0;
            margin-bottom: 0;
            text-transform: uppercase;
            margin-top: 0;
        }

        .title-style-1 {
            padding: 15px 0 10px 9px;
        }

        .title-style>a {
            font-size: 15px;
            color: #222;
            position: relative;
            text-decoration: none
        }

        .title-style>a.logo-1 {
            display: inline-block;
            width: 70px;
            vertical-align: middle;
        }

        .title-style>a.logo-1 img {
            display: block;
            max-width: 100%;
            position: static;
            height: auto;
        }

        .title-style:after {}

        .icon-video-big {
            position: absolute;
            left: 50%;
            top: 50%;
            width: 40px;
            height: 40px;
            display: inline-block;
            background: url(https://cdncuoi.tuoitre.vn/ttc/source/img/icon-play-big.png) 0 0 no-repeat;
            transition: all .2s ease-in-out 0s;
            margin-top: -20px;
            margin-left: -20px;
            background-size: cover
        }

        .tit.time {
            right: 0;
            bottom: 0;
            padding: 2px 3px;
            background: rgba(0, 0, 0, .6);
            color: #fff;
            z-index: 2;
            position: absolute;
            text-transform: uppercase;
            font-size: 10px
        }

        .outer-s .icon-video-big {
            width: 24px;
            height: 24px;
            margin: 0;
            left: 5px;
            bottom: 5px;
            top: auto
        }

        .outerlink {
            margin-right: auto;
            font-size: 12px;
            display: inline-flex;
            align-items: flex-end
        }

        .outerlink a {
            display: inline-block;
            color: #999;
            font-weight: 500;
            margin-left: 15px;
            text-decoration: none
        }

        .title-style>a.logo {
            position: absolute;
            height: 19px;
            right: 0;
            top: 11px;
            width: 60px;
            margin-right: 10px;
        }

        .title-style-1:after {
            position: absolute;
            left: 0;
            top: 50%;
            height: 14px;
            width: 4px;
            background: #e32;
            content: "";
            margin-top: -5px;
        }
        .outer-tag { display: block; margin-top: 8px; overflow: hidden; width: 100%; overflow-x: auto;}
        .outer-tag .inner {  }
        .outer-tag .inner a { width: auto; margin-right: 8px;
            text-decoration: none;
            font-weight: 500;
            font-size: 12px;
            text-transform: none;
            padding: 3px 5px 3px 5px;
            background: #f1f1f1;
            border-radius: 0;
            display: inline-block;
            padding: 6px 12px 4px 12px;
            border-radius: 12.5px;
            color: #333;
        }

    </style>

</head>

<body>
<div class="box-block-1">
    <?php $domain = (env('APP_ENV') == 'production') ? getenv('FRONTEND_CDN_URL') : getenv('FRONTEND_URL');?>
    <h2 class="title-style"><a class="logo-1" target="blank" href="<?=$domain?>" title="Tuổi Trẻ Cười">
            <img src="<?=getenv('VCC_ASSET_CDN')?>/ttc/source/img/logo-pc.png" alt="">
        </a>
        <div class="outerlink">
            <a href="/tin-tuc" title="Tin ...Tức Cười" target="_blank">Tin ...Tức Cười</a>
            <a href="/biem-hoa" title="Biếm họa" target="_blank">Biếm họa</a>
            <a href="/video" title="Video" target="_blank">Video</a>
        </div>
    </h2>
    <div class="inner-box">
        <?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '1']); // Feature?>
    </div>
</div>
<?php echo $this->render('views/analytics') ?>
</body>
</html>
