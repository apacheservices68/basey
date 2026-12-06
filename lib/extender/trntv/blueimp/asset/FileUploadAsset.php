<?php

namespace lib\extender\trntv\blueimp\asset;

use yii\bootstrap4\BootstrapAsset;
use yii\web\AssetBundle;

class FileUploadAsset extends \dosamigos\fileupload\FileUploadAsset
{
    public $sourcePath = '@old-bower/blueimp-file-upload';

    public $depends = [
        'yii\web\JqueryAsset',
        BootstrapAsset::class,
    ];
}
