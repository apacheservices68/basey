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
            line-height: 11px!important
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
            line-height: 11px!important;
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
            padding-bottom: 62.5%
        }

        .art h3 {
            font-weight: 500;
            position: relative;
            font-size: 13px;
            margin-top: 6px;
            margin-bottom: 12px;
            box-orient: vertical;
            min-height: 25px;
            -webkit-box-orient: vertical;
            display: -webkit-box;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: normal;
            -webkit-line-clamp: 2;
            line-clamp: 2
        }

        .art h3 a {
            color: #303030;
            text-decoration: none
        }

        .art-b h3 {
            color: #303030;
            font-size: 20px;
            line-height: 25px;
            margin: 11px 0 4px 0;
            font-weight: bold;
            font-stretch: condensed;
            padding-right: 18px;
            position: relative;
        }
        .art-b p { margin: 0 0 10px 0;     padding-right: 18px;
            font-size: 14px;
            color: #222;
            opacity: .8;
            line-height: 18px;     -webkit-box-orient: vertical;
            display: -webkit-box;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: normal;
            -webkit-line-clamp: 2;
            line-clamp: 2; }
        .art-s h3 {     color: #1c1c1a; font-weight: 700; padding-left: 10px;
            font-size: 18px;
            line-height: 1.3;
            margin-bottom: 10px; margin-top: 0;      flex-grow: 1; width: 10px;}

        .hasComment {
            padding-right: 15px
        }

        .art-b {

        }

        .outer-s {

        }

        .inner-box {
            display: block;
        }

        .title-style {
            font-size: 15px;
            font-weight: 700;
            color: #222;
            position: relative;
            padding: 12px 0 9px 8px;
            margin-bottom: 0;
            text-transform: uppercase;
            margin-top: 0
        }

        .title-style>a {
            font-size: 15px;
            color: #222;
            position: relative;
            text-decoration: none
        }

        .title-style:after {
            position: absolute;
            left: 0;
            top: 50%;
            height: 12px;
            width: 4px;
            background: #e32;
            content: "";
            margin-top: -5px
        }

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
        .art-s { display: flex; border-top: 1px dotted #d8d8d8; padding: 10px 0; }
        .outer-left { width: 125px; }
        .ico {
            background: url(https://cdncuoi.tuoitre.vn/ttc/source/img/sprite_icon16v14.png) no-repeat;
            background-size: 16px auto;
            display: block;
        }
        .ico.news-type-image {
            background-position: 0 -1003px;
            width: 16px;
            height: 16px;
            display: inline-block;
            margin: 5px 4px 0 0;
        }
        .icon-title-type.icon-video {
            background: url(https://cdncuoi.tuoitre.vn/ttc/source/img/sprite_icon16v14-1.png) no-repeat;
            background-position: 0 -134px;
            width: 17px;
            height: 17px;
            background-size: cover;
            display: inline-block;
            margin-top: 4px;
            margin-right: 4px;
        }
    </style>

</head>

<body>
<div class="box-block-1">

    <div class="inner-box">
        <?=BlockRenderTemplateWidget::widget(['page' => $page, 'region' => '1']); // Main?>
    </div>
</div>
</body>
<?php echo $this->render('views/analytics') ?>
</html>