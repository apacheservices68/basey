<?php
namespace backend\modules\resource\asset;

use rmrevin\yii\fontawesome\NpmFreeAssetBundle;
use yii\bootstrap5\BootstrapAsset;
use yii\bootstrap5\BootstrapPluginAsset;
use yii\web\JqueryAsset;

class ResizeAsset extends \yii\web\AssetBundle
{
    public $sourcePath = '@backend/modules/resource/web/cropper';

    public $css = [
        'css/cropper.css',
        'css/main.css',
    ];
    public $js = [
        'js/cropper.js',
        'js/main.js',
    ];

    public $depends = [
        JqueryAsset::class,
        BootstrapPluginAsset::class,
        NpmFreeAssetBundle::class,
    ];
}