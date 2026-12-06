<?php
namespace template\desktop\defaults\assets;

use yii;
use yii\web\AssetBundle;

class DefaultAsset extends AssetBundle
{
    public $sourcePath = '@asset/desktop/defaults';
    public $js = [
        'js/jquery-3.1.1.slim.min.js',
        'js/popper.min.js',
        'js/bootstrap.min.js'
    ];

    public $css = [
        'css/bootstrap4.min.css',
        'css/sticky-footer.css'
    ];

}