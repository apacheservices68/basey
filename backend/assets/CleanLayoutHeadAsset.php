<?php

namespace backend\assets;

use yii\web\AssetBundle;

class CleanLayoutHeadAsset extends AssetBundle
{
    public $sourcePath = '@backend/web';

    public $js = [
        'js/clean/js/jquery.bgiframe.js',
        'js/clean/js/backend.js',
        'js/clean/js/start.js',
        'js/clean/js/js/jquery.browser.js',
        'js/clean/js/jquery.prettyPhoto.js',
    ];

    public $css = [
        'css/clean/css/jquery.qtip.min.css',
        'css/clean/css/select2.min.css',
        'css/clean/css/prettyPhoto.min.css',
        'css/clean/css/datepicker.min.css',
        'css/clean/css/jquery.contextMenu.min.css',
        'css/clean/css/style-clean.css',
//        'css/clean/css/custom.css',
        'css/clean/css/picker.min.js.css',
        'css/clean/css/jquery-ui-slider-pips.css',
        'css/clean/css/bootstrap-switch.css',
        'css/clean/css/plugins/jquery-easy-pie-chart/jquery.easy-pie-chart.css',
        'css/clean/css/css/owl.carousel.css',
        'css/clean/css/css/slidebars.css',
//        'css/clean/css/css/style.css',
//        'css/clean/css/css/style-responsive.css',
    ];

    public $depends = [
        'yii\web\YiiAsset',
        'common\assets\AdminLte',
//		'common\assets\Html5shiv',
//        'backend\assets\HeadJsAsset'
    ];
    public $jsOptions = ['position' => \yii\web\View::POS_HEAD];
}