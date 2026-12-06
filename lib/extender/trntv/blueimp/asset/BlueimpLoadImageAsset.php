<?php
namespace lib\extender\trntv\blueimp\asset;

use yii\web\AssetBundle;

/**
 * FileUploadPlusAsset
 *
 * @author Antonio Ramirez <hola@2amigos.us>
 */
class BlueimpLoadImageAsset extends AssetBundle
{
    public $sourcePath = '@old-bower/blueimp-load-image';
    public $js = [
        'js/load-image.all.min.js',
    ];
}
