<?php
namespace lib\extender\trntv\blueimp\asset;

use yii\web\AssetBundle;

class FileUploadPlusAsset extends \dosamigos\fileupload\FileUploadPlusAsset
{
    public $sourcePath = '@old-bower/blueimp';
    public $depends = [
        FileUploadPlusAsset::class,
        BlueimpLoadImageAsset::class,
        BlueimpCanvasToBlobAsset::class,
    ];
}
