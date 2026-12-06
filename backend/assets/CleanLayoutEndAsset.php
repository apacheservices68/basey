<?php


namespace backend\assets;


use yii\web\AssetBundle;

class CleanLayoutEndAsset extends AssetBundle
{
    public $sourcePath = '@backend/web';

    public $js = [
        'js/clean/js/jquery.qtip.min.js',
        'js/clean/js/jquery.contextMenu.min.js',
//		'js/clean/js/select2.min.js',
        'js/clean/js/http_build_query.min.js',
        'js/clean/js/datepicker.min.js',
        'js/clean/js/datepicker.vi.min.js',
        'js/clean/js/elastic.min.js',
        'js/clean/js/rangyinputs.min.js',
        'js/clean/js/bootbox.min.js',
        'js/clean/js/picker.min.js',
        'js/clean/js/jquery-ui-slider-pips.js',
        'js/clean/js/jquery.sticky.js',
        'js/clean/js/js/slidebars.min.js',
        'js/clean/js/js/jquery.dcjqaccordion.2.7.js',
        'js/clean/js/js/jquery.scrollTo.min.js',
        'js/clean/js/js/jquery.nicescroll.js',
        'js/clean/js/js/jquery.sparkline.js',
        'js/clean/js/js/owl.carousel.js',
        'js/clean/js/js/jquery.customSelect.min.js',
        'js/clean/js/js/respond.min.js',
        'js/clean/js/js/common-scripts.js',
        'js/clean/js/js/bootstrap-switch.js',
    ];

    public $jsOptions = ['position' => \yii\web\View::POS_END];
}