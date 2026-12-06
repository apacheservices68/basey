<?php
namespace lib\extender\trntv\blueimp\asset;

use yii\web\AssetBundle;

class BlueimpFileuploadAsset extends AssetBundle
{
    public $sourcePath = '@old-bower/blueimp-file-upload';

    public $css = [
        'css/jquery.fileupload.css'
    ];

    public $js = [
        'js/vendor/jquery.ui.widget.js',
        'js/jquery.iframe-transport.js',
        'js/jquery.fileupload.js',
        'js/jquery.fileupload-process.js',
        'js/jquery.fileupload-image.js',
        'js/jquery.fileupload-validate.js'
    ];

    public $depends = [
        'yii\web\JqueryAsset',
        'trntv\filekit\widget\BlueimpLoadImageAsset'
    ];
}
