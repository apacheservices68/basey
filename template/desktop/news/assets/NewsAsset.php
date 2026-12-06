<?php
namespace template\desktop\news\assets;

use yii\bootstrap4\BootstrapAsset;
use yii\web\YiiAsset;

class NewsAsset extends \yii\web\AssetBundle
{
    public $sourcePath = '@asset/desktop/news';
    public $js = [
//        'js/jquery.js',
//        'js/bootstrap.min.js'
        'js/popper.min.js',
        'js/jquery.magnific-popup.min.js',
        'js/owl.carousel.min.js',
        'js/moment.min.js',
        'js/jquery.sticky-kit.min.js',
        'js/jquery.easy-ticker.min.js',
        'js/jquery.subscribe-better.min.js',
        'js/theia-sticky-sidebar.min.js',
        'js/main.js',
        'js/switcher.js',
        'https://ajax.cloudflare.com/cdn-cgi/scripts/7089c43e/cloudflare-static/rocket-loader.min.js'
    ];

    public $css = [
//        'css/bootstrap.min.css',
        'css/font-awesome.min.css',
        'css/magnific-popup.css',
        'css/owl.carousel.css',
        'css/subscribe-better.css',
        'css/main.css',
        'css/presets/preset1.css',
        'css/responsive.css',
    ];

    public $depends = [
        YiiAsset::class,
        BootstrapAsset::class,
    ];
}